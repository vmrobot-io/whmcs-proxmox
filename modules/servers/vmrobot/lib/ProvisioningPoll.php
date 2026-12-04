<?php
namespace VMRobot;
use WHMCS\Database\Capsule;

/** Provider GET reconciliation only: no create, power, billing or termination calls. */
final class ProvisioningPoll
{
    public static function run(): array
    {
        $stats=['checked'=>0,'ready'=>0,'errors'=>0];$started=microtime(true);
    try {
        if (!Capsule::schema()->hasTable('mod_vmrobot_provisioning')) return $stats;
        $rows = Capsule::table('mod_vmrobot_provisioning')
            ->join('tblhosting', 'tblhosting.id', '=', 'mod_vmrobot_provisioning.service_id')
            ->join('tblproducts', 'tblproducts.id', '=', 'tblhosting.packageid')
            ->where('tblproducts.servertype', 'vmrobot')->where('tblhosting.domainstatus', 'Active')
            ->where(function ($query) {
                $query->where('mod_vmrobot_provisioning.intent', 'like', '%"state":"accepted"%')
                    ->orWhere('mod_vmrobot_provisioning.intent', 'like', '%"state":"submitted"%');
            })
            ->orderBy('mod_vmrobot_provisioning.updated_at')->limit(20)
            ->select('tblhosting.id', 'tblhosting.packageid', 'tblhosting.server')->get();
        foreach ($rows as $service) {
            if (microtime(true)-$started>45) break;
            $stats['checked']++;
            $id = (int)$service->id;
            $locked = false;
            try {
                $locked = \VMRobot\Helpers::acquireProvisioningLock($id);
                if (!$locked) continue;
                $intent = \VMRobot\Helpers::getProvisioningIntent($id);
                if (!in_array($intent['state'] ?? '', ['accepted','submitted'], true)) continue;
                $params = ['serviceid'=>$id, 'packageid'=>(int)$service->packageid, 'serverid'=>(int)$service->server];
                $machineId = \VMRobot\Helpers::getServiceMachineId($params);
                if (!$machineId && ($intent['state'] ?? '') === 'submitted') {
                    $found = \VMRobot\Helpers::findExistingMachine($params,$id,$intent['name'] ?? '',1);
                    if (!empty($found['id'])) {
                        \VMRobot\Helpers::saveServiceMachineId($id,$found['id']);
                        $patch = ['state'=>'accepted','machine_id'=>$found['id']];
                        $foundConn = trim((string)($found['connection_id'] ?? $found['connectionId'] ?? ''));
                        if (\VMRobot\Helpers::isUuid($foundConn)) {
                            $patch['actual_connection_id'] = strtolower($foundConn);
                        }
                        \VMRobot\Helpers::saveProvisioningIntent($id,$patch);
                        $machineId = $found['id'];
                    }
                }
                if (!$machineId) {
                    Capsule::table('mod_vmrobot_provisioning')->where('service_id',$id)->update(['updated_at'=>date('Y-m-d H:i:s')]);
                    continue;
                }
                $res = \VMRobot\Helpers::getMachineDetailsWithAccessReady($params,$machineId);
                if (empty($res['success'])) {
                    Capsule::table('mod_vmrobot_provisioning')->where('service_id',$id)->update(['updated_at'=>date('Y-m-d H:i:s')]);
                    continue;
                }
                $machine = $res['data'];
                $ip = $machine['ip_address'] ?? $machine['ipAddress'] ?? '';
                if (filter_var($ip,FILTER_VALIDATE_IP)) \VMRobot\Helpers::saveServiceIpAddress($id,$ip);
                $ready = \VMRobot\Helpers::normalizeBoolField($machine['access_ready'] ?? false);
                if ($ready && in_array($machine['status'] ?? '',['running','stopped','shutdown'],true) && (int)($machine['vmid'] ?? 0)>0) {
                    \VMRobot\Helpers::saveProvisioningIntent($id,['state'=>'ready']);
                    $stats['ready']++;
                    \VMRobot\Helpers::logServiceActivity($id,$machineId,'provision_ready','API erişim hazırlığını doğruladı.');
                } else {
                    // Move to the back of the next bounded cron batch, without inventing readiness.
                    \VMRobot\Helpers::saveProvisioningIntent($id,['state'=>'accepted']);
                }
            } catch (\Throwable $ignored) {
                $stats['errors']++;
                // Keep durable state. Neither retry POST nor reactivate suspended/cancelled services.
                try { Capsule::table('mod_vmrobot_provisioning')->where('service_id',$id)->update(['updated_at'=>date('Y-m-d H:i:s')]); } catch (\Throwable $ignoredWrite) {}
            } finally {
                if ($locked) \VMRobot\Helpers::releaseProvisioningLock($id);
            }
        }
    } catch (\Throwable $ignored) { $stats['errors']++; }

        return $stats;
    }
}
