<?php
/**
 * VMRobot WHMCS Provisioning Module Language File - English
 */

$_LANG['vmr_welcome']                  = 'Welcome';
$_LANG['vmr_rdns_disabled'] = 'Reverse DNS is disabled on this connection.';
$_LANG['vmr_rdns_unavailable'] = 'Reverse DNS information is currently unavailable.';
$_LANG['vmr_error_guest_agent'] = 'The server guest agent is not ready. Start the server and wait for it to finish booting before changing its password.';
$_LANG['vmr_error_machine_busy'] = 'Another server operation is in progress. Wait for it to finish, then try again.';
$_LANG['vmr_error_task_failed'] = 'The infrastructure task failed. Check the activity log; if a power or restore task is still running, wait for it to finish.';
$_LANG['vmr_error_boot_failed'] = 'The server did not become ready after boot. Check the activity log and its Proxmox task.';
$_LANG['vmr_no_expiry']                = 'No expiry';
$_LANG['vmr_subtitle']                 = 'Your virtual server is being provisioned on VMRobot infrastructure';
$_LANG['vmr_step1_base']               = 'Preparing disk space...';
$_LANG['vmr_step1_done']               = 'Disk space prepared successfully.';
$_LANG['vmr_step2_base']               = 'Copying operating system template...';
$_LANG['vmr_step2_done']               = 'Operating system template copied.';
$_LANG['vmr_step3_base']               = 'Configuring network settings...';
$_LANG['vmr_step3_done']               = 'Network settings configured.';
$_LANG['vmr_step4_base']               = 'Applying security rules...';
$_LANG['vmr_step4_done']               = 'Security rules applied.';
$_LANG['vmr_step5_base']               = 'Starting the system...';
$_LANG['vmr_step5_done']               = 'System started.';
$_LANG['vmr_retry']                    = 'Retry';
$_LANG['vmr_live_connecting']          = 'Connecting live to VMRobot infrastructure, please wait...';
$_LANG['vmr_setup_completed']          = 'Setup 100% completed! Opening management panel...';
$_LANG['vmr_setup_error_title']        = 'Provisioning Error';

$_LANG['vmr_tab_overview']             = 'Overview';
$_LANG['vmr_tab_graphics']             = 'Graphics';
$_LANG['vmr_tab_backups']              = 'Backups';
$_LANG['vmr_tab_snapshots']            = 'Snapshots';
$_LANG['vmr_tab_network']              = 'Network & Reverse DNS';
$_LANG['vmr_tab_activity']             = 'Activity Logs';
$_LANG['vmr_tab_settings']             = 'Management & Reinstall';
$_LANG['vmr_vnc_console']              = 'VNC CONSOLE';
$_LANG['vmr_vnc_info']                 = 'VNC Console access is provided directly via SSH/Terminal. Please connect using your server IP address and root password.';

$_LANG['vmr_status_running']           = 'ACTIVE (RUNNING)';
$_LANG['vmr_status_stopped']           = 'STOPPED';

$_LANG['vmr_cpu']                      = 'CPU';
$_LANG['vmr_ram']                      = 'MEMORY';
$_LANG['vmr_disk']                     = 'STORAGE';
$_LANG['vmr_network']                  = 'NETWORK / TRAFFIC';

$_LANG['vmr_server_info_title']        = 'Server Information & Access';
$_LANG['vmr_server_name']              = 'Server Name';
$_LANG['vmr_username']                 = 'Username';
$_LANG['vmr_status']                   = 'Status';
$_LANG['vmr_package']                  = 'Package Name';
$_LANG['vmr_uptime']                   = 'Uptime';
$_LANG['vmr_ip_address']               = 'IP Address';
$_LANG['vmr_gateway']                  = 'Gateway';
$_LANG['vmr_root_password']            = 'Root Password';
$_LANG['vmr_os']                       = 'Operating System';
$_LANG['vmr_created_at']               = 'Created At';
$_LANG['vmr_copied']                   = 'Copied!';
$_LANG['vmr_copy']                     = 'Copy';
$_LANG['vmr_show_hide_pass']           = 'Show / Hide Password';
$_LANG['vmr_calculating']              = 'Calculating...';

$_LANG['vmr_time_remaining_label']     = 'REMAINING SERVICE TIME';
$_LANG['vmr_days']                     = 'Days';
$_LANG['vmr_reg_date']                 = 'Registered';
$_LANG['vmr_due_date']                 = 'Expires';
$_LANG['vmr_renewal_price']            = 'Renewal Price';
$_LANG['vmr_go_to_invoice']            = 'Go to Invoice';

$_LANG['vmr_quick_pass_title']         = 'Update Root Password';
$_LANG['vmr_quick_pass_desc']          = 'Direct password change via QEMU Guest Agent';
$_LANG['vmr_quick_reinstall_title']    = 'Reinstall Operating System';
$_LANG['vmr_quick_reinstall_desc']     = 'Wipe disk and install a fresh OS';

$_LANG['vmr_hourly']                   = 'Hourly';
$_LANG['vmr_daily']                    = 'Daily';
$_LANG['vmr_weekly']                   = 'Weekly';
$_LANG['vmr_cpu_usage']                = 'CPU Usage';
$_LANG['vmr_ram_usage']                = 'RAM Usage';
$_LANG['vmr_net_traffic']              = 'Network Traffic (I/O)';
$_LANG['vmr_disk_io']                  = 'Disk Read/Write';

$_LANG['vmr_backups_title']            = 'Server Backups & Snapshots';
$_LANG['vmr_backups_desc']             = 'VMRobot and Proxmox automated backup records';
$_LANG['vmr_create_backup_btn']        = 'Take Instant Backup';
$_LANG['vmr_backup_target']            = 'Target / Storage';
$_LANG['vmr_backup_type']              = 'Type';
$_LANG['vmr_backup_size']              = 'Size';
$_LANG['vmr_backup_date']              = 'Date';
$_LANG['vmr_backup_status']            = 'Status';
$_LANG['vmr_backup_actions']           = 'Actions';
$_LANG['vmr_backup_completed']         = 'Completed';
$_LANG['vmr_backup_restore_btn']       = 'Restore';
$_LANG['vmr_backup_delete_btn']        = 'Delete';
$_LANG['vmr_no_backups_found']         = 'No backup records found for this server.';

$_LANG['vmr_snapshots_title']          = 'Snapshot Management';
$_LANG['vmr_snapshots_desc']           = 'Freeze and save your server state and restore whenever needed.';
$_LANG['vmr_create_snapshot_btn']      = 'Take New Snapshot';
$_LANG['vmr_snapshot_name']            = 'Snapshot Name';
$_LANG['vmr_snapshot_desc_label']      = 'Description (Optional)';
$_LANG['vmr_snapshot_ram_label']       = 'Include RAM State (Live state, slower)';
$_LANG['vmr_snapshot_date']            = 'Creation Date';
$_LANG['vmr_snapshot_rollback_btn']    = 'Rollback';
$_LANG['vmr_snapshot_delete_btn']      = 'Delete';
$_LANG['vmr_no_snapshots_found']       = 'No snapshot records found for this server.';

$_LANG['vmr_rdns_title']               = 'Reverse DNS (rDNS / PTR) Management';
$_LANG['vmr_rdns_desc']                = 'Configure PTR records (e.g., mail.yourdomain.com) for your server IP address.';
$_LANG['vmr_rdns_ip']                  = 'IP Address';
$_LANG['vmr_rdns_ptr']                 = 'PTR Hostname (FQDN)';
$_LANG['vmr_rdns_ptr_placeholder']     = 'e.g.: mail.yourdomain.com';
$_LANG['vmr_rdns_update_btn']          = 'Update PTR Record';
$_LANG['vmr_rdns_not_assigned']        = 'No IP address assigned to server yet, rDNS cannot be managed.';

$_LANG['vmr_activity_title']           = 'Activity Logs & History';
$_LANG['vmr_activity_desc']            = 'Recent actions performed on your server and account.';
$_LANG['vmr_activity_action']          = 'Action';
$_LANG['vmr_activity_details']         = 'Details';
$_LANG['vmr_activity_ip']              = 'Request IP';
$_LANG['vmr_activity_date']            = 'Date';
$_LANG['vmr_no_activity_found']        = 'No activity history found.';

$_LANG['vmr_change_pass_title']        = 'Change Root Password';
$_LANG['vmr_change_pass_desc']         = 'Instantly updates root password via QEMU Guest Agent while the server is active.';
$_LANG['vmr_new_password']             = 'New Root Password';
$_LANG['vmr_new_pass_placeholder']     = 'Strong password with at least 8 characters';
$_LANG['vmr_btn_update_pass']          = 'Update Password';

$_LANG['vmr_reinstall_title']          = 'Reinstall Operating System (Reset)';
$_LANG['vmr_reinstall_warning']        = 'CAUTION: This action will permanently erase ALL data on the server and install the chosen new operating system.';
$_LANG['vmr_new_template']             = 'New OS Template';
$_LANG['vmr_new_pass_opt']             = 'New Root Password (Optional)';
$_LANG['vmr_new_pass_opt_placeholder'] = 'If left empty, existing password will be preserved';
$_LANG['vmr_btn_reinstall']            = 'Reinstall (Reset All Data)';

$_LANG['vmr_msg_start']                = 'Server started successfully.';
$_LANG['vmr_msg_stop']                 = 'Server stopped forcefully.';
$_LANG['vmr_msg_reboot']               = 'Server rebooted.';
$_LANG['vmr_msg_shutdown']             = 'Server shut down gracefully.';
$_LANG['vmr_msg_pass_changed']         = 'Root password updated successfully!';
$_LANG['vmr_msg_reinstalled']          = 'OS reinstallation initiated. Please wait for setup to finish.';
$_LANG['vmr_msg_snapshot_created']     = 'Snapshot created successfully.';
$_LANG['vmr_msg_snapshot_rollbacked']  = 'Snapshot rollback completed. If the server is stopped, use Start to boot it.';
$_LANG['vmr_msg_snapshot_deleted']     = 'Snapshot deleted successfully.';
$_LANG['vmr_msg_backup_created']       = 'Backup creation initiated.';
$_LANG['vmr_msg_backup_restored']      = 'Backup restore started. Follow the server status until it finishes.';
$_LANG['vmr_msg_backup_deleted']       = 'Backup deleted successfully.';
$_LANG['vmr_msg_rdns_updated']         = 'Reverse DNS (PTR) record updated successfully.';
$_LANG['vmr_msg_schedule_run']         = 'Backup schedule executed successfully.';
$_LANG['vmr_msg_target_refreshed']     = 'Backup storage target refreshed successfully.';
$_LANG['vmr_csrf_error']               = 'Security token verification failed (CSRF). Please refresh and try again.';

// Backup Schedules & Storage Targets
$_LANG['vmr_backup_schedules_title']   = 'Automated Backup Schedules';
$_LANG['vmr_backup_schedules_desc']    = 'Periodic automated backup tasks configured for your server.';
$_LANG['vmr_schedule_name']            = 'Task Name';
$_LANG['vmr_schedule_target']          = 'Target Storage';
$_LANG['vmr_schedule_cron']            = 'Schedule (Cron)';
$_LANG['vmr_schedule_next']            = 'Next Execution';
$_LANG['vmr_schedule_run_btn']         = 'Run Now';
$_LANG['vmr_no_schedules_found']       = 'No active backup schedules found.';
$_LANG['vmr_backup_targets_title']     = 'Backup Storage Targets';
$_LANG['vmr_backup_targets_desc']      = 'Local and cloud storage destinations where backups are preserved.';
$_LANG['vmr_target_name']              = 'Storage Name';
$_LANG['vmr_target_type']              = 'Storage Type';
$_LANG['vmr_target_capacity']          = 'Capacity / Status';
$_LANG['vmr_target_refresh_btn']       = 'Refresh Target';
$_LANG['vmr_select_backup_target']     = 'Select Backup Storage:';

// Multi-IP & Network Management
$_LANG['vmr_ip_management_title']      = 'IP Addresses & Network Configuration';
$_LANG['vmr_ip_management_desc']       = 'All IP addresses and reverse DNS (PTR) records configured for your server.';
$_LANG['vmr_ip_type']                  = 'IP Type';
$_LANG['vmr_ip_type_primary']          = 'Primary IP';
$_LANG['vmr_ip_type_secondary']        = 'Additional IP';
$_LANG['vmr_ip_subnet']                = 'Subnet / Netmask';
$_LANG['vmr_ip_gateway']               = 'Gateway';
$_LANG['vmr_ip_rdns_ptr']              = 'Reverse DNS (PTR)';
$_LANG['vmr_edit_ptr_btn']             = 'Edit PTR';

// Proxmox Infrastructure Details
$_LANG['vmr_proxmox_specs_title']      = 'Proxmox Infrastructure & Node Specs';
$_LANG['vmr_proxmox_node']             = 'Connected Proxmox Node';
$_LANG['vmr_proxmox_storage']          = 'Storage Pool';
$_LANG['vmr_proxmox_bridge']           = 'Network Interface (Bridge)';

$_LANG['vmr_confirm_start']            = 'Start the server?';
$_LANG['vmr_confirm_restart']          = 'Reboot the server?';
$_LANG['vmr_confirm_shutdown']         = 'Shut down the server gracefully?';
$_LANG['vmr_confirm_stop']             = 'CAUTION: Server will be stopped immediately! Continue?';
$_LANG['vmr_confirm_change_pass']      = 'Change root password?';
$_LANG['vmr_confirm_reinstall']        = '⚠️ WARNING: ALL data on the server will be permanently deleted!\n\nAre you sure you want to proceed?';
$_LANG['vmr_confirm_snapshot_rollback']= 'CAUTION: Server will be rolled back to the selected snapshot. Any changes made after the snapshot may be lost! The server may stop; you may need to start it when rollback finishes.\n\nContinue?';
$_LANG['vmr_confirm_snapshot_delete']  = 'Delete this snapshot?';
$_LANG['vmr_confirm_backup_restore']   = '⚠️ WARNING: Restoring this backup will revert server data to the backup date.\n\nContinue?';
$_LANG['vmr_confirm_backup_delete']    = 'Permanently delete this backup?';
$_LANG['vmr_confirm_schedule_run']     = 'Run this backup schedule now?';
$_LANG['vmr_confirm_target_refresh']   = 'Refresh this backup storage target?';

// Additional UI and Activity Strings
$_LANG['vmr_hours']                    = 'h';
$_LANG['vmr_minutes']                  = 'm';
$_LANG['vmr_seconds']                  = 's';
$_LANG['vmr_chart_download']           = 'Download (Mb/s)';
$_LANG['vmr_chart_upload']             = 'Upload (Mb/s)';
$_LANG['vmr_snapshot_desc_placeholder']= 'e.g.: Backup before upgrade';
$_LANG['vmr_not_defined']              = 'Not Defined';
$_LANG['vmr_loading_templates']        = 'Loading operating systems...';
$_LANG['vmr_no_targets_found']         = 'No storage targets found.';
$_LANG['vmr_no_ips_found']             = 'No IP address assigned to this server.';
$_LANG['vmr_status_success']           = 'Success';
$_LANG['vmr_status_failed']            = 'Failed';
$_LANG['vmr_status_pending']           = 'Pending';
$_LANG['vmr_processing']               = 'Processing...';
$_LANG['vmr_connection_error']         = 'Connection error: ';

// Live Power Action Notifications (AJAX Pending)
$_LANG['vmr_pending_start']            = 'Sending start command to server, please wait...';
$_LANG['vmr_pending_reboot']           = 'Sending reboot command to server, please wait...';
$_LANG['vmr_pending_shutdown']         = 'Sending shutdown command to server, please wait...';
$_LANG['vmr_pending_stop']             = 'Sending stop command to server, please wait...';
$_LANG['vmr_pending_general']          = 'Sending command, please wait...';

// v1.1.0 Access, Port & Backup Status Strings
$_LANG['vmr_connection_access']        = 'Connection Method & Port';
$_LANG['vmr_custom_port']              = 'Custom Port';
$_LANG['vmr_admin_password']           = 'Administrator Password';
$_LANG['vmr_app_access']               = 'Application Access URL';
$_LANG['vmr_backup_addon_missing']     = 'Backup functionality is not enabled for this service. Please contact support for details.';
$_LANG['vmr_backup_addon_expired']     = 'Backup service is temporarily unavailable. Please contact our support team.';
$_LANG['vmr_backup_token_forbidden']   = 'Backup operations are currently unavailable due to permission restrictions. Please contact support.';
$_LANG['vmr_backup_storage_unavailable']= 'Backup storage is currently unreachable. Please try again shortly.';
$_LANG['vmr_backup_target_unconfigured']= 'No backup target is configured for this product; creating new backups is disabled.';
$_LANG['vmr_rdp_ready_wait']           = 'Server is starting; waiting for Windows Remote Desktop (RDP) access to become ready...';
