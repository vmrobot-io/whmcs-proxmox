{*
 * VMRobot WHMCS Provisioning Modülü — Müşteri Paneli Şablonu (Smarty)
 * Netiyo / Gilroy / Solar Icons Ultra Premium Tema
 *}

{* Global Font ve İkon Scriptleri *}
{* Inline SVG icons keep controls visible without third-party requests. *}


{* 1. KURULUM / HOŞ GELDİNİZ EKRANI (DARK PREMIUM STEPPER) *}
<div id="vmr-setup-screen" style="display:{if $isProvisioning}block{else}none{/if}; background:#000000; background-image: radial-gradient(#1c1c1e 1px, transparent 1px); background-size: 28px 28px; color:#ffffff; padding: 65px 25px; border-radius: 16px; font-family: 'Gilroy', 'Plus Jakarta Sans', -apple-system, sans-serif; text-align: center; box-shadow: 0 12px 48px rgba(0,0,0,0.9); margin: 15px 0;">
    <h1 style="font-size: 44px; font-weight: 400; letter-spacing: -0.5px; margin: 0 0 12px 0; color: #ffffff;">{$LANG.vmr_welcome|escape}</h1>
    <p style="font-size: 16px; color: #8a8a93; margin: 0 0 50px 0; font-weight: 300;">{$LANG.vmr_subtitle|escape}</p>

    <div style="max-width: 460px; margin: 0 auto; text-align: left;">
        <div id="vmr-step-1" class="vmr-step-row" style="display: flex; align-items: center; margin-bottom: 24px; transition: all 0.3s ease;">
            <div class="vmr-step-icon" style="width: 28px; height: 28px; margin-right: 18px; display: flex; align-items: center; justify-content: center; position: relative;">
                <div class="vmr-circle" style="width: 20px; height: 20px; border-radius: 50%; border: 2px solid #ff7700; box-sizing: border-box;"></div>
            </div>
            <div class="vmr-step-title" style="font-size: 16px; color: #888888; font-weight: 400; letter-spacing: 0.2px;">{$LANG.vmr_step1_base|escape}</div>
        </div>

        <div id="vmr-step-2" class="vmr-step-row" style="display: flex; align-items: center; margin-bottom: 24px; transition: all 0.3s ease;">
            <div class="vmr-step-icon" style="width: 28px; height: 28px; margin-right: 18px; display: flex; align-items: center; justify-content: center; position: relative;">
                <div class="vmr-circle" style="width: 20px; height: 20px; border-radius: 50%; border: 2px solid #ff7700; box-sizing: border-box;"></div>
            </div>
            <div class="vmr-step-title" style="font-size: 16px; color: #888888; font-weight: 400; letter-spacing: 0.2px;">{$LANG.vmr_step2_base|escape}</div>
        </div>

        <div id="vmr-step-3" class="vmr-step-row" style="display: flex; align-items: center; margin-bottom: 24px; transition: all 0.3s ease;">
            <div class="vmr-step-icon" style="width: 28px; height: 28px; margin-right: 18px; display: flex; align-items: center; justify-content: center; position: relative;">
                <div class="vmr-circle" style="width: 20px; height: 20px; border-radius: 50%; border: 2px solid #ff7700; box-sizing: border-box;"></div>
            </div>
            <div class="vmr-step-title" style="font-size: 16px; color: #888888; font-weight: 400; letter-spacing: 0.2px;">{$LANG.vmr_step3_base|escape}</div>
        </div>

        <div id="vmr-step-4" class="vmr-step-row" style="display: flex; align-items: center; margin-bottom: 24px; transition: all 0.3s ease;">
            <div class="vmr-step-icon" style="width: 28px; height: 28px; margin-right: 18px; display: flex; align-items: center; justify-content: center; position: relative;">
                <div class="vmr-circle" style="width: 20px; height: 20px; border-radius: 50%; border: 2px solid #ff7700; box-sizing: border-box;"></div>
            </div>
            <div class="vmr-step-title" style="font-size: 16px; color: #888888; font-weight: 400; letter-spacing: 0.2px;">{$LANG.vmr_step4_base|escape}</div>
        </div>

        <div id="vmr-step-5" class="vmr-step-row" style="display: flex; align-items: center; margin-bottom: 24px; transition: all 0.3s ease;">
            <div class="vmr-step-icon" style="width: 28px; height: 28px; margin-right: 18px; display: flex; align-items: center; justify-content: center; position: relative;">
                <div class="vmr-circle" style="width: 20px; height: 20px; border-radius: 50%; border: 2px solid #ff7700; box-sizing: border-box;"></div>
            </div>
            <div class="vmr-step-title" style="font-size: 16px; color: #888888; font-weight: 400; letter-spacing: 0.2px;">{$LANG.vmr_step5_base|escape}</div>
        </div>
    </div>

    <!-- Kurulum Hata Mesaj Alanı -->
    <div id="vmr-setup-error-box" style="display:none; max-width:520px; margin: 25px auto 0 auto; background: rgba(220,53,69,0.15); border: 1px solid #dc3545; color: #ff8080; padding: 14px 18px; border-radius: 8px; font-size: 14px; text-align: center;">
        <div id="vmr-setup-error-text"></div>
        <button type="button" onclick="vmrCleanReload();" style="margin-top:12px; background:#ff7700; color:#000; border:none; padding:7px 18px; border-radius:4px; font-weight:600; cursor:pointer; font-size:13px;">{$LANG.vmr_retry|escape}</button>
    </div>

    <div id="vmr-live-indicator" style="margin-top: 38px; font-size: 13px; color: #ff7700; display: inline-flex; align-items: center; background: rgba(255,119,0,0.08); padding: 9px 20px; border-radius: 24px; border: 1px solid rgba(255,119,0,0.25);">
        <span class="vmr-pulse-dot" style="width: 8px; height: 8px; border-radius: 50%; background: #ff7700; margin-right: 10px; display: inline-block;"></span>
        <span id="vmr-live-text">{$LANG.vmr_live_connecting|escape}</span>
    </div>
</div>

{* 2. YÖNETİM PANELİ (ULTRA MODERN GILROY + SOLAR ICONS THEME) *}
<div id="vmr-management-panel" style="display:{if $isProvisioning}none{else}block{/if};" class="ny-wrapper vmr-wrapper">

    {if $error}
        <div class="alert-box error" id="vmr-static-error">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false" class="vmr-icon " width="22" height="22"><g fill="currentColor"><path d="M12 3C9.68925 3 8.23007 5.58716 5.31171 10.7615L4.94805 11.4063C2.52291 15.7061 1.31034 17.856 2.40626 19.428C3.50217 21 6.21356 21 11.6363 21H12.3637C17.7864 21 20.4978 21 21.5937 19.428C22.6897 17.856 21.4771 15.7061 19.0519 11.4063L18.6883 10.7615C15.7699 5.58716 14.3107 3 12 3Z" opacity=".5"></path><path d="M12 7.25C12.4142 7.25 12.75 7.58579 12.75 8V13C12.75 13.4142 12.4142 13.75 12 13.75C11.5858 13.75 11.25 13.4142 11.25 13V8C11.25 7.58579 11.5858 7.25 12 7.25Z"></path><path d="M12 17C12.5523 17 13 16.5523 13 16C13 15.4477 12.5523 15 12 15C11.4477 15 11 15.4477 11 16C11 16.5523 11.4477 17 12 17Z"></path></g></svg>
            <div>{$error|escape}</div>
        </div>
    {/if}

    {if $success}
        <div class="alert-box success" id="vmr-static-success">
            <svg width="22" height="22" class="vmr-icon " xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/></svg>
            <div>{$success|escape}</div>
        </div>
    {/if}

    <!-- Dinamik AJAX Bildirim Alanı (Overview & Güç Yönetimi) -->
    <div id="vmr-ajax-alert" class="alert-box" style="display:none; transition: all 0.3s ease;">
        <svg id="vmr-ajax-alert-icon" width="22" height="22" class="vmr-icon " xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/></svg>
        <div id="vmr-ajax-alert-text"></div>
    </div>

    <!-- HEADER SECTION -->
    <div class="ny-header">
        <div class="header-left">
            <div class="d-flex align-items-center mb-2" style="gap:12px;">
                <div class="server-title" id="vmr_live_vmname">{$vmName|escape}</div>
                <div id="vmr_live_status_dot" class="status-dot-pulse {if $status eq 'running'}green{else}red{/if}" title="{if $status eq 'running'}{$LANG.vmr_status_running|escape}{else}{$LANG.vmr_status_stopped|escape}{/if}"></div>
            </div>

            <div class="d-flex align-items-center gap-2">
                <span class="node-badge" id="vmr_live_node"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false" class="vmr-icon " width="24" height="24"><g fill="currentColor"><path fill-rule="evenodd" d="M22 14.3529C22 17.4717 19.4416 20 16.2857 20H10.4995C9.55792 18.7465 9 17.1884 9 15.5C9 11.3579 12.3579 8 16.5 8C17.009 8 17.5062 8.05071 17.9868 8.14736C18.0649 8.42841 18.1216 8.71822 18.1551 9.01498C20.393 9.78024 22 11.8811 22 14.3529Z" clip-rule="evenodd" opacity=".5"></path><path d="M12.4762 4C9.32028 4 6.7619 6.52827 6.7619 9.64706C6.7619 10.3369 6.88706 10.9978 7.11616 11.6089C6.8475 11.5567 6.56983 11.5294 6.28571 11.5294C3.91878 11.5294 2 13.4256 2 15.7647C2 18.1038 3.91878 20 6.28571 20H10.4995C9.55792 18.7465 9 17.1884 9 15.5C9 11.3579 12.3579 8 16.5 8C17.009 8 17.5062 8.05071 17.9868 8.14736C17.9721 8.09441 17.9566 8.04178 17.9403 7.98948C17.2237 5.67956 15.0484 4 12.4762 4Z"></path></g></svg> {$node|escape}</span>
                <div class="ip-pill" id="vmr_live_ip_pill" onclick="vmrCopy(document.getElementById('vmr_live_ip_val').innerText.trim(), this)" title="{$LANG.vmr_ip_address|escape}">
                    <span id="vmr_live_ip_val">{$ip|escape}</span> <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false" class="vmr-icon copy-icon" width="24" height="24"><g fill="currentColor"><path d="M6.59961 11.3974C6.59961 8.67119 6.59961 7.3081 7.44314 6.46118C8.28667 5.61426 9.64432 5.61426 12.3596 5.61426H15.2396C17.9549 5.61426 19.3125 5.61426 20.1561 6.46118C20.9996 7.3081 20.9996 8.6712 20.9996 11.3974V16.2167C20.9996 18.9429 20.9996 20.306 20.1561 21.1529C19.3125 21.9998 17.9549 21.9998 15.2396 21.9998H12.3596C9.64432 21.9998 8.28667 21.9998 7.44314 21.1529C6.59961 20.306 6.59961 18.9429 6.59961 16.2167V11.3974Z"></path><path d="M4.17157 3.17157C3 4.34315 3 6.22876 3 10V12C3 15.7712 3 17.6569 4.17157 18.8284C4.78913 19.446 5.6051 19.738 6.79105 19.8761C6.59961 19.0353 6.59961 17.8796 6.59961 16.2167V11.3974C6.59961 8.6712 6.59961 7.3081 7.44314 6.46118C8.28667 5.61426 9.64432 5.61426 12.3596 5.61426H15.2396C16.8915 5.61426 18.0409 5.61426 18.8777 5.80494C18.7403 4.61146 18.4484 3.79154 17.8284 3.17157C16.6569 2 14.7712 2 11 2C7.22876 2 5.34315 2 4.17157 3.17157Z" opacity=".5"></path></g></svg>
                </div>
            </div>
        </div>

        <!-- CONTROLS CONTAINER -->
        <div class="controls-container">
            <div class="control-group-vibrant" id="vmr_live_controls">
                {if $status neq 'running'}
                    <button type="button" class="btn-ctrl-vibrant start" data-vmr-action="power" data-power="start" data-confirm="{$LANG.vmr_confirm_start|escape}" title="{$LANG.vmr_confirm_start|escape}"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false" class="vmr-icon " width="24" height="24"><g fill="currentColor"><path fill-rule="evenodd" d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z" clip-rule="evenodd" opacity=".5"></path><path d="M15.4137 13.059L10.6935 15.8458C9.93371 16.2944 9 15.7105 9 14.7868V9.21316C9 8.28947 9.93371 7.70561 10.6935 8.15419L15.4137 10.941C16.1954 11.4026 16.1954 12.5974 15.4137 13.059Z"></path></g></svg></button>
                {else}
                    <button type="button" class="btn-ctrl-vibrant restart" data-vmr-action="power" data-power="reboot" data-confirm="{$LANG.vmr_confirm_restart|escape}" title="{$LANG.vmr_confirm_restart|escape}"><svg class="vmr-icon " width="24" height="24" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 7v5h-5M4 17v-5h5M20 12a8 8 0 0 0-14-5m-2 5a8 8 0 0 0 14 5"/></svg></button>
                    <button type="button" class="btn-ctrl-vibrant shutdown" data-vmr-action="power" data-power="shutdown" data-confirm="{$LANG.vmr_confirm_shutdown|escape}" title="{$LANG.vmr_confirm_shutdown|escape}"><svg class="vmr-icon " width="24" height="24" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 3v8m-5-6a8 8 0 1 0 10 0"/></svg></button>
                    <button type="button" class="btn-ctrl-vibrant stop" data-vmr-action="power" data-power="stop" data-confirm="{$LANG.vmr_confirm_stop|escape}" title="{$LANG.vmr_confirm_stop|escape}"><svg class="vmr-icon " width="24" height="24" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"/><rect x="9" y="9" width="6" height="6" rx="1"/></svg></button>
                {/if}
            </div>

            <div class="divider-v"></div>
            <button type="button" class="btn-vnc" data-vmr-action="console" title="{$LANG.vmr_vnc_console|escape}">
                <svg width="20" height="20" class="vmr-icon " xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="m7 9 3 3-3 3m6 0h4"/></svg> {$LANG.vmr_vnc_console|escape}
            </button>
        </div>
    </div>

    <!-- TAB NAVIGATION -->
    <div class="ny-nav">
        <a href="javascript:void(0)" class="nav-link-c active" id="vmr-nav-overview" onclick="vmrShowTab('overview', this)"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false" class="vmr-icon " width="24" height="24"><g fill="currentColor"><path d="M6.5 13C8.62132 13 9.68181 13.0002 10.3408 13.6592C10.9998 14.3182 11 15.3787 11 17.5C11 19.6213 10.9998 20.6818 10.3408 21.3408C9.68181 21.9998 8.62132 22 6.5 22C4.37868 22 3.31819 21.9998 2.65918 21.3408C2.00017 20.6818 2 19.6213 2 17.5C2 15.3787 2.00017 14.3182 2.65918 13.6592C3.31819 13.0002 4.37868 13 6.5 13Z"></path><path d="M6.63379 2C9.19304 2 11.2684 4.07458 11.2686 6.63379C11.2686 9.19316 9.19316 11.2686 6.63379 11.2686C4.07458 11.2684 2 9.19304 2 6.63379C2.00019 4.0747 4.0747 2.00019 6.63379 2Z"></path><g opacity=".5"><path d="M17.3662 12.7314C19.9256 12.7314 22.001 14.8068 22.001 17.3662C22.0008 19.9254 19.9255 22 17.3662 22C14.8071 21.9998 12.7326 19.9253 12.7324 17.3662C12.7324 14.807 14.807 12.7316 17.3662 12.7314Z"></path><path d="M17.5 2C19.6213 2 20.6818 2.00017 21.3408 2.65918C21.9998 3.31819 22 4.37868 22 6.5C22 8.62132 21.9998 9.68181 21.3408 10.3408C20.6818 10.9998 19.6213 11 17.5 11C15.3787 11 14.3182 10.9998 13.6592 10.3408C13.0002 9.68181 13 8.62132 13 6.5C13 4.37868 13.0002 3.31819 13.6592 2.65918C14.3182 2.00017 15.3787 2 17.5 2Z"></path></g></g></svg> {$LANG.vmr_tab_overview|escape}</a>
        <a href="javascript:void(0)" class="nav-link-c" id="vmr-nav-graphics" onclick="vmrShowTab('graphics', this)"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false" class="vmr-icon " width="24" height="24"><g fill="currentColor"><path d="M21 21.25C21.4142 21.25 21.75 21.5858 21.75 22C21.75 22.4142 21.4142 22.75 21 22.75H3C2.58579 22.75 2.25 22.4142 2.25 22C2.25 21.5858 2.58579 21.25 3 21.25H21Z"></path><path d="M5 9C5.94281 9 6.41414 9.00008 6.70703 9.29297C6.99992 9.58586 7 10.0572 7 11V17C7 17.9428 6.99992 18.4141 6.70703 18.707C6.41414 18.9999 5.94281 19 5 19C4.05719 19 3.58586 18.9999 3.29297 18.707C3.00008 18.4141 3 17.9428 3 17V11C3 10.0572 3.00008 9.58586 3.29297 9.29297C3.58586 9.00008 4.05719 9 5 9Z"></path><g opacity=".5"><path d="M12 5C12.9428 5 13.4141 5.00008 13.707 5.29297C13.9999 5.58586 14 6.05719 14 7V17C14 17.9428 13.9999 18.4141 13.707 18.707C13.4141 18.9999 12.9428 19 12 19C11.0572 19 10.5859 18.9999 10.293 18.707C10.0001 18.4141 10 17.9428 10 17V7C10 6.05719 10.0001 5.58586 10.293 5.29297C10.5859 5.00008 11.0572 5 12 5Z"></path><path d="M19 2C19.9428 2 20.4141 2.00008 20.707 2.29297C20.9999 2.58586 21 3.05719 21 4V17C21 17.9428 20.9999 18.4141 20.707 18.707C20.4141 18.9999 19.9428 19 19 19C18.0572 19 17.5859 18.9999 17.293 18.707C17.0001 18.4141 17 17.9428 17 17V4C17 3.05719 17.0001 2.58586 17.293 2.29297C17.5859 2.00008 18.0572 2 19 2Z"></path></g></g></svg> {$LANG.vmr_tab_graphics|escape}</a>
        <a href="javascript:void(0)" class="nav-link-c" id="vmr-nav-snapshots" onclick="vmrShowTab('snapshots', this)"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false" class="vmr-icon " width="24" height="24"><g fill="currentColor"><path d="M9.77778 21H14.2222C17.3433 21 18.9038 21 20.0248 20.2646C20.51 19.9462 20.9267 19.5371 21.251 19.0607C22 17.9601 22 16.4279 22 13.3636C22 10.2994 22 8.76721 21.251 7.6666C20.9267 7.19014 20.51 6.78104 20.0248 6.46268C19.3044 5.99013 18.4027 5.82123 17.022 5.76086C16.3631 5.76086 15.7959 5.27068 15.6667 4.63636C15.4728 3.68489 14.6219 3 13.6337 3H10.3663C9.37805 3 8.52715 3.68489 8.33333 4.63636C8.20412 5.27068 7.63685 5.76086 6.978 5.76086C5.59733 5.82123 4.69555 5.99013 3.97524 6.46268C3.48995 6.78104 3.07328 7.19014 2.74902 7.6666C2 8.76721 2 10.2994 2 13.3636C2 16.4279 2 17.9601 2.74902 19.0607C3.07328 19.5371 3.48995 19.9462 3.97524 20.2646C5.09624 21 6.65675 21 9.77778 21Z" opacity=".5"></path><path d="M17.5562 9.27246C17.096 9.27246 16.7229 9.63877 16.7229 10.0906C16.7229 10.5425 17.096 10.9088 17.5562 10.9088H18.6673C19.1276 10.9088 19.5007 10.5425 19.5007 10.0906C19.5007 9.63877 19.1276 9.27246 18.6673 9.27246H17.5562Z"></path><path fill-rule="evenodd" d="M12.0007 9.27246C9.69946 9.27246 7.83398 11.104 7.83398 13.3634C7.83398 15.6227 9.69946 17.4543 12.0007 17.4543C14.3018 17.4543 16.1673 15.6227 16.1673 13.3634C16.1673 11.104 14.3018 9.27246 12.0007 9.27246ZM12.0007 10.9088C10.6199 10.9088 9.50065 12.0078 9.50065 13.3634C9.50065 14.719 10.6199 15.8179 12.0007 15.8179C13.3814 15.8179 14.5007 14.719 14.5007 13.3634C14.5007 12.0078 13.3814 10.9088 12.0007 10.9088Z" clip-rule="evenodd"></path></g></svg> {$LANG.vmr_tab_snapshots|escape}</a>
        <a href="javascript:void(0)" class="nav-link-c" id="vmr-nav-backups" onclick="vmrShowTab('backups', this)"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false" class="vmr-icon " width="24" height="24"><g fill="currentColor"><path d="M20 18C20 20.2091 16.4183 22 12 22C7.58172 22 4 20.2091 4 18V6C4 8.20914 7.58172 10 12 10C16.4183 10 20 8.20914 20 6V18Z" opacity=".5"></path><path d="M12 2C16.4183 2 20 3.79086 20 6C20 8.20914 16.4183 10 12 10C7.58172 10 4 8.20914 4 6C4 3.79086 7.58172 2 12 2Z"></path><path d="M20 12C20 14.2091 16.4183 16 12 16C7.58172 16 4 14.2091 4 12V6C4 8.20914 7.58172 10 12 10C16.4183 10 20 8.20914 20 6V12Z" opacity=".5"></path></g></svg> {$LANG.vmr_tab_backups|escape}</a>
        <a href="javascript:void(0)" class="nav-link-c" id="vmr-nav-network" onclick="vmrShowTab('network', this)"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false" class="vmr-icon " width="24" height="24"><g fill="currentColor"><path fill-rule="evenodd" d="M2.02783 11.25C2.41136 6.07745 6.72957 2 12.0001 2C11.1693 2 10.4295 2.36421 9.82093 2.92113C9.21541 3.47525 8.70371 4.24878 8.28983 5.16315C7.87352 6.08292 7.55013 7.15868 7.33126 8.32611C7.1558 9.26194 7.04903 10.2485 7.01344 11.25H2.02783ZM2.02783 12.75H7.01344C7.04903 13.7515 7.1558 14.7381 7.33126 15.6739C7.55013 16.8413 7.87351 17.9171 8.28983 18.8368C8.70371 19.7512 9.21541 20.5247 9.82093 21.0789C10.4295 21.6358 11.1693 22 12.0001 22C6.72957 22 2.41136 17.9226 2.02783 12.75Z" clip-rule="evenodd"></path><path d="M12.0001 2C12.831 2 13.5708 2.36421 14.1793 2.92113C14.7849 3.47525 15.2966 4.24878 15.7104 5.16315C16.1267 6.08292 16.4501 7.15868 16.669 8.32612C16.8445 9.26194 16.9512 10.2485 16.9868 11.25H21.9724C21.5889 6.07745 17.2707 2 12.0001 2Z"></path><path d="M16.669 15.6739C16.4501 16.8413 16.1267 17.9171 15.7104 18.8368C15.2966 19.7512 14.7849 20.5247 14.1793 21.0789C13.5708 21.6358 12.831 22 12.0001 22C17.2707 22 21.5889 17.9226 21.9724 12.75H16.9868C16.9512 13.7515 16.8445 14.7381 16.669 15.6739Z"></path><g opacity=".5"><path d="M12.0002 3.39551C11.7252 3.39551 11.3699 3.51252 10.9568 3.89058C10.5406 4.27142 10.124 4.86831 9.7559 5.68153C9.39025 6.48936 9.09334 7.46456 8.88902 8.55435C8.72811 9.41258 8.62829 10.3223 8.59326 11.2502H15.4071C15.3721 10.3223 15.2723 9.41258 15.1113 8.55435C14.907 7.46457 14.6101 6.48937 14.2445 5.68153C13.8764 4.86831 13.4597 4.27142 13.0436 3.89058C12.6305 3.51252 12.2752 3.39551 12.0002 3.39551Z"></path><path d="M8.88902 15.446C9.09334 16.5358 9.39025 17.511 9.7559 18.3188C10.124 19.132 10.5406 19.7289 10.9568 20.1097C11.3699 20.4878 11.7252 20.6048 12.0002 20.6048C12.2752 20.6048 12.6305 20.4878 13.0436 20.1097C13.4597 19.7289 13.8764 19.132 14.2445 18.3188C14.6101 17.511 14.907 16.5358 15.1113 15.446C15.2723 14.5877 15.3721 13.678 15.4071 12.7502H8.59326C8.62829 13.678 8.72811 14.5877 8.88902 15.446Z"></path></g></g></svg> {$LANG.vmr_tab_network|escape}</a>
        <a href="javascript:void(0)" class="nav-link-c" id="vmr-nav-activity" onclick="vmrShowTab('activity', this)"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false" class="vmr-icon " width="24" height="24"><g fill="currentColor"><path fill-rule="evenodd" d="M5.07868 5.06891C8.87402 1.27893 15.0437 1.31923 18.8622 5.13778C22.6824 8.95797 22.7211 15.1313 18.9262 18.9262C15.1312 22.7211 8.95793 22.6824 5.13774 18.8622C2.87389 16.5984 1.93904 13.5099 2.34047 10.5812C2.39672 10.1708 2.775 9.88377 3.18537 9.94002C3.59575 9.99627 3.88282 10.3745 3.82658 10.7849C3.4866 13.2652 4.27782 15.881 6.1984 17.8016C9.44288 21.0461 14.6664 21.0646 17.8655 17.8655C21.0646 14.6664 21.046 9.44292 17.8015 6.19844C14.5587 2.95561 9.33889 2.93539 6.13935 6.12957L6.88705 6.13333C7.30126 6.13541 7.63535 6.47288 7.63327 6.88709C7.63119 7.3013 7.29372 7.63539 6.87951 7.63331L4.33396 7.62052C3.92269 7.61845 3.58981 7.28556 3.58774 6.8743L3.57495 4.32874C3.57286 3.91454 3.90696 3.57707 4.32117 3.57498C4.73538 3.5729 5.07285 3.907 5.07493 4.32121L5.07868 5.06891Z" clip-rule="evenodd"></path><path d="M12 7.25C12.4142 7.25 12.75 7.58579 12.75 8V11.6893L15.0303 13.9697C15.3232 14.2626 15.3232 14.7374 15.0303 15.0303C14.7374 15.3232 14.2626 15.3232 13.9697 15.0303L11.5429 12.6036C11.3554 12.416 11.25 12.1617 11.25 11.8964V8C11.25 7.58579 11.5858 7.25 12 7.25Z" opacity=".5"></path></g></svg> {$LANG.vmr_tab_activity|escape}</a>
        <a href="javascript:void(0)" class="nav-link-c" id="vmr-nav-settings" onclick="vmrShowTab('settings', this)"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false" class="vmr-icon " width="24" height="24"><g fill="currentColor"><path fill-rule="evenodd" d="M12.4277 2C11.3139 2 10.2995 2.6007 8.27081 3.80211L7.58466 4.20846C5.55594 5.40987 4.54158 6.01057 3.98466 7C3.42773 7.98943 3.42773 9.19084 3.42773 11.5937V12.4063C3.42773 14.8092 3.42773 16.0106 3.98466 17C4.54158 17.9894 5.55594 18.5901 7.58466 19.7915L8.27081 20.1979C10.2995 21.3993 11.3139 22 12.4277 22C13.5416 22 14.5559 21.3993 16.5847 20.1979L17.2708 19.7915C19.2995 18.5901 20.3139 17.9894 20.8708 17C21.4277 16.0106 21.4277 14.8092 21.4277 12.4063V11.5937C21.4277 9.19084 21.4277 7.98943 20.8708 7C20.3139 6.01057 19.2995 5.40987 17.2708 4.20846L16.5847 3.80211C14.5559 2.6007 13.5416 2 12.4277 2Z" clip-rule="evenodd" opacity=".5"></path><path d="M12.4277 8.25C10.3567 8.25 8.67773 9.92893 8.67773 12C8.67773 14.0711 10.3567 15.75 12.4277 15.75C14.4988 15.75 16.1777 14.0711 16.1777 12C16.1777 9.92893 14.4988 8.25 12.4277 8.25Z"></path></g></svg> {$LANG.vmr_tab_settings|escape}</a>
    </div>

        <!-- TAB 1: GENEL BAKIŞ (OVERVIEW) -->
        <div id="vmr-tab-overview" class="vmr-tab-content active">
            <div class="vmr-overview-grid">
                <!-- Sol Kolon: Metrik Kartları & Bilgi Kartı -->
                <div class="vmr-overview-main">
                    <!-- 4 Ring Metric Card -->
                    <div class="vmr-overview-metrics">
                        <!-- 1. CPU -->
                        <div class="col-6 col-md-3">
                            <div class="metric-card-fixed">
                                <div class="ring-container-sm">
                                    <div class="ring-fill" style="background: conic-gradient(#0F172A 0% 18%, #E2E8F0 18% 100%);"></div>
                                    <div class="ring-hole-sm">{$cores|escape}</div>
                                </div>
                                <div class="metric-info-fixed"><h6>{$LANG.vmr_cpu|escape}</h6><h3>{$cores|escape} <small>Core</small></h3></div>
                            </div>
                        </div>

                        <!-- 2. RAM -->
                        <div class="col-6 col-md-3">
                            <div class="metric-card-fixed">
                                <div class="ring-container-sm">
                                    <div class="ring-fill" style="background: conic-gradient(#3B82F6 0% 45%, #E2E8F0 45% 100%);"></div>
                                    <div class="ring-hole-sm">{$ramGb|escape} GB</div>
                                </div>
                                <div class="metric-info-fixed"><h6>{$LANG.vmr_ram|escape}</h6><h3>{$ramGb|escape} <span>GB</span></h3></div>
                            </div>
                        </div>

                        <!-- 3. DISK -->
                        <div class="col-6 col-md-3">
                            <div class="metric-card-fixed">
                                <div class="ring-container-sm">
                                    <div class="ring-fill" style="background: conic-gradient(#10B981 0% 32%, #E2E8F0 32% 100%);"></div>
                                    <div class="ring-hole-sm">{$diskGb|escape} GB</div>
                                </div>
                                <div class="metric-info-fixed"><h6>{$LANG.vmr_disk|escape}</h6><h3>{$diskGb|escape} <span>GB</span></h3></div>
                            </div>
                        </div>

                        <!-- 4. NETWORK -->
                        <div class="col-6 col-md-3"><div class="metric-card-fixed">
                            <div class="ring-container-sm vmr-network-ring"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false" class="vmr-icon" width="26" height="26"><g fill="currentColor"><path fill-rule="evenodd" d="M2.02783 11.25C2.41136 6.07745 6.72957 2 12.0001 2C11.1693 2 10.4295 2.36421 9.82093 2.92113C9.21541 3.47525 8.70371 4.24878 8.28983 5.16315C7.87352 6.08292 7.55013 7.15868 7.33126 8.32611C7.1558 9.26194 7.04903 10.2485 7.01344 11.25H2.02783ZM2.02783 12.75H7.01344C7.04903 13.7515 7.1558 14.7381 7.33126 15.6739C7.55013 16.8413 7.87351 17.9171 8.28983 18.8368C8.70371 19.7512 9.21541 20.5247 9.82093 21.0789C10.4295 21.6358 11.1693 22 12.0001 22C6.72957 22 2.41136 17.9226 2.02783 12.75Z" clip-rule="evenodd"></path><path d="M12.0001 2C12.831 2 13.5708 2.36421 14.1793 2.92113C14.7849 3.47525 15.2966 4.24878 15.7104 5.16315C16.1267 6.08292 16.4501 7.15868 16.669 8.32612C16.8445 9.26194 16.9512 10.2485 16.9868 11.25H21.9724C21.5889 6.07745 17.2707 2 12.0001 2Z"></path><path d="M16.669 15.6739C16.4501 16.8413 16.1267 17.9171 15.7104 18.8368C15.2966 19.7512 14.7849 20.5247 14.1793 21.0789C13.5708 21.6358 12.831 22 12.0001 22C17.2707 22 21.5889 17.9226 21.9724 12.75H16.9868C16.9512 13.7515 16.8445 14.7381 16.669 15.6739Z"></path><g opacity=".5"><path d="M12.0002 3.39551C11.7252 3.39551 11.3699 3.51252 10.9568 3.89058C10.5406 4.27142 10.124 4.86831 9.7559 5.68153C9.39025 6.48936 9.09334 7.46456 8.88902 8.55435C8.72811 9.41258 8.62829 10.3223 8.59326 11.2502H15.4071C15.3721 10.3223 15.2723 9.41258 15.1113 8.55435C14.907 7.46457 14.6101 6.48937 14.2445 5.68153C13.8764 4.86831 13.4597 4.27142 13.0436 3.89058C12.6305 3.51252 12.2752 3.39551 12.0002 3.39551Z"></path><path d="M8.88902 15.446C9.09334 16.5358 9.39025 17.511 9.7559 18.3188C10.124 19.132 10.5406 19.7289 10.9568 20.1097C11.3699 20.4878 11.7252 20.6048 12.0002 20.6048C12.2752 20.6048 12.6305 20.4878 13.0436 20.1097C13.4597 19.7289 13.8764 19.132 14.2445 18.3188C14.6101 17.511 14.907 16.5358 15.1113 15.446C15.2723 14.5877 15.3721 13.678 15.4071 12.7502H8.59326C8.62829 13.678 8.72811 14.5877 8.88902 15.446Z"></path></g></g></svg></div>
                            <div class="metric-info-fixed"><h6>{$LANG.vmr_network|escape}</h6><h3 id="vmr_net_val">—</h3></div>
                            <div id="vmr_spark_bars" hidden aria-hidden="true"><div class="spark-bar"></div><div class="spark-bar"></div><div class="spark-bar"></div><div class="spark-bar"></div><div class="spark-bar"></div></div>
                        </div></div>
                    </div>

                    <!-- Sunucu Detay Bilgileri Kartı -->
                    <div class="info-card">
                        <div class="info-header">
                            <div class="d-flex align-items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false" class="vmr-icon " style="color:var(--secondary);" width="18" height="18"><g fill="currentColor"><g opacity=".5"><path d="M6 13H18C19.8856 13 20.8284 13 21.4142 13.5858C22 14.1716 22 15.1144 22 17C22 18.8856 22 19.8284 21.4142 20.4142C20.8284 21 19.8856 21 18 21H6C4.11438 21 3.17157 21 2.58579 20.4142C2 19.8284 2 18.8856 2 17C2 15.1144 2 14.1716 2.58579 13.5858C3.17157 13 4.11438 13 6 13Z"></path><path d="M6 3H18C19.8856 3 20.8284 3 21.4142 3.58579C22 4.17157 22 5.11438 22 7C22 8.88562 22 9.82843 21.4142 10.4142C20.8284 11 19.8856 11 18 11H6C4.11438 11 3.17157 11 2.58579 10.4142C2 9.82843 2 8.88562 2 7C2 5.11438 2 4.17157 2.58579 3.58579C3.17157 3 4.11438 3 6 3Z"></path></g><path d="M10.25 7C10.25 6.58579 10.5858 6.25 11 6.25H18C18.4142 6.25 18.75 6.58579 18.75 7C18.75 7.41421 18.4142 7.75 18 7.75H11C10.5858 7.75 10.25 7.41421 10.25 7Z"></path><path d="M5.25 7C5.25 6.58579 5.58579 6.25 6 6.25H8C8.41421 6.25 8.75 6.58579 8.75 7C8.75 7.41421 8.41421 7.75 8 7.75H6C5.58579 7.75 5.25 7.41421 5.25 7Z"></path><path d="M10.25 17C10.25 16.5858 10.5858 16.25 11 16.25H18C18.4142 16.25 18.75 16.5858 18.75 17C18.75 17.4142 18.4142 17.75 18 17.75H11C10.5858 17.75 10.25 17.4142 10.25 17Z"></path><path d="M5.25 17C5.25 16.5858 5.58579 16.25 6 16.25H8C8.41421 16.25 8.75 16.5858 8.75 17C8.75 17.4142 8.41421 17.75 8 17.75H6C5.58579 17.75 5.25 17.4142 5.25 17Z"></path></g></svg>
                                <h6 class="m-0 fw-bold text-secondary text-uppercase" style="letter-spacing:1px;font-size:12.8px;">{$LANG.vmr_server_info_title|escape}</h6>
                            </div>
                            <span class="badge bg-light text-dark border">VMID: #{$vmid|default:'—'|escape}</span>
                        </div>

                        <div class="info-body">
                            <div class="vmr-server-details-grid">
                                <!-- Sol Sütun -->
                                <div class="col-md-6 border-end-custom">
                                    <div class="info-row"><span class="lbl"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false" class="vmr-icon " width="24" height="24"><g fill="currentColor"><g opacity=".5"><path d="M6 13H18C19.8856 13 20.8284 13 21.4142 13.5858C22 14.1716 22 15.1144 22 17C22 18.8856 22 19.8284 21.4142 20.4142C20.8284 21 19.8856 21 18 21H6C4.11438 21 3.17157 21 2.58579 20.4142C2 19.8284 2 18.8856 2 17C2 15.1144 2 14.1716 2.58579 13.5858C3.17157 13 4.11438 13 6 13Z"></path><path d="M6 3H18C19.8856 3 20.8284 3 21.4142 3.58579C22 4.17157 22 5.11438 22 7C22 8.88562 22 9.82843 21.4142 10.4142C20.8284 11 19.8856 11 18 11H6C4.11438 11 3.17157 11 2.58579 10.4142C2 9.82843 2 8.88562 2 7C2 5.11438 2 4.17157 2.58579 3.58579C3.17157 3 4.11438 3 6 3Z"></path></g><path d="M10.25 7C10.25 6.58579 10.5858 6.25 11 6.25H18C18.4142 6.25 18.75 6.58579 18.75 7C18.75 7.41421 18.4142 7.75 18 7.75H11C10.5858 7.75 10.25 7.41421 10.25 7Z"></path><path d="M5.25 7C5.25 6.58579 5.58579 6.25 6 6.25H8C8.41421 6.25 8.75 6.58579 8.75 7C8.75 7.41421 8.41421 7.75 8 7.75H6C5.58579 7.75 5.25 7.41421 5.25 7Z"></path><path d="M10.25 17C10.25 16.5858 10.5858 16.25 11 16.25H18C18.4142 16.25 18.75 16.5858 18.75 17C18.75 17.4142 18.4142 17.75 18 17.75H11C10.5858 17.75 10.25 17.4142 10.25 17Z"></path><path d="M5.25 17C5.25 16.5858 5.58579 16.25 6 16.25H8C8.41421 16.25 8.75 16.5858 8.75 17C8.75 17.4142 8.41421 17.75 8 17.75H6C5.58579 17.75 5.25 17.4142 5.25 17Z"></path></g></svg> {$LANG.vmr_server_name|escape}</span><span class="val" id="vmr_live_info_name">{$vmName|escape}</span></div>
                                    <div class="info-row"><span class="lbl"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false" class="vmr-icon " width="24" height="24"><g fill="currentColor"><circle cx="12" cy="6" r="4"></circle><path d="M20 17.5C20 19.9853 20 22 12 22C4 22 4 19.9853 4 17.5C4 15.0147 7.58172 13 12 13C16.4183 13 20 15.0147 20 17.5Z" opacity=".5"></path></g></svg> {$LANG.vmr_username|escape}</span><span class="val" id="vmr_live_user_val">{$ciUser|default:'root'|escape}</span></div>
                                    <div class="info-row">
                                        <span class="lbl"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false" class="vmr-icon " width="24" height="24"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="m7 9 3 3-3 3m6 0h4"/></svg> {$LANG.vmr_connection_access|default:'Bağlantı Yöntemi ve Port'|escape}</span>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="val font-monospace" id="vmr_live_access_val">{$accessProtocol|default:'SSH'|escape} :{$accessPort|default:22|escape}</span>
                                            <span class="badge bg-light text-dark border" id="vmr_live_custom_port_badge" style="font-size:11px;{if !$accessIsCustomPort}display:none;{/if}">{$LANG.vmr_custom_port|default:'Özel Port'|escape}</span>
                                            <button type="button" class="btn-credential-action" id="vmr_live_connect_copy" data-vmr-action="copy" data-copy="{$accessConnectHint|default:''|escape}" title="{$accessConnectHint|default:''|escape}" style="{if empty($accessConnectHint)}display:none;{/if}"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false" class="vmr-icon " width="24" height="24"><g fill="currentColor"><path d="M6.59961 11.3974C6.59961 8.67119 6.59961 7.3081 7.44314 6.46118C8.28667 5.61426 9.64432 5.61426 12.3596 5.61426H15.2396C17.9549 5.61426 19.3125 5.61426 20.1561 6.46118C20.9996 7.3081 20.9996 8.6712 20.9996 11.3974V16.2167C20.9996 18.9429 20.9996 20.306 20.1561 21.1529C19.3125 21.9998 17.9549 21.9998 15.2396 21.9998H12.3596C9.64432 21.9998 8.28667 21.9998 7.44314 21.1529C6.59961 20.306 6.59961 18.9429 6.59961 16.2167V11.3974Z"></path><path d="M4.17157 3.17157C3 4.34315 3 6.22876 3 10V12C3 15.7712 3 17.6569 4.17157 18.8284C4.78913 19.446 5.6051 19.738 6.79105 19.8761C6.59961 19.0353 6.59961 17.8796 6.59961 16.2167V11.3974C6.59961 8.6712 6.59961 7.3081 7.44314 6.46118C8.28667 5.61426 9.64432 5.61426 12.3596 5.61426H15.2396C16.8915 5.61426 18.0409 5.61426 18.8777 5.80494C18.7403 4.61146 18.4484 3.79154 17.8284 3.17157C16.6569 2 14.7712 2 11 2C7.22876 2 5.34315 2 4.17157 3.17157Z" opacity=".5"></path></g></svg></button>
                                        </div>
                                    </div>
                                    {if !empty($appAccess) && !empty($appAccess.url)}
                                    <div class="info-row" id="vmr_app_access_row">
                                        <span class="lbl"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false" class="vmr-icon " width="24" height="24"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg> {$LANG.vmr_app_access|default:'Uygulama Erişim Adresi'|escape}</span>
                                        <a class="val font-monospace" href="{$appAccess.url|escape}" target="_blank" rel="noopener noreferrer">{$appAccess.label|escape}</a>
                                    </div>
                                    {/if}
                                    <div class="info-row"><span class="lbl"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false" class="vmr-icon " width="24" height="24"><g fill="currentColor"><path d="M3.37752 5.08241C3 5.62028 3 7.21907 3 10.4167V11.9914C3 17.6294 7.23896 20.3655 9.89856 21.5273C10.62 21.8424 10.9807 22 12 22C13.0193 22 13.38 21.8424 14.1014 21.5273C16.761 20.3655 21 17.6294 21 11.9914V10.4167C21 7.21907 21 5.62028 20.6225 5.08241C20.245 4.54454 18.7417 4.02996 15.7351 3.00079L15.1623 2.80472C13.595 2.26824 12.8114 2 12 2C11.1886 2 10.405 2.26824 8.83772 2.80472L8.26491 3.00079C5.25832 4.02996 3.75503 4.54454 3.37752 5.08241Z" opacity=".5"></path><path d="M15.0595 10.4995C15.3353 10.1905 15.3085 9.71643 14.9995 9.44055C14.6905 9.16468 14.2164 9.19152 13.9406 9.5005L10.9286 12.8739L10.0595 11.9005C9.78359 11.5915 9.30947 11.5647 9.0005 11.8406C8.69152 12.1164 8.66468 12.5905 8.94055 12.8995L10.3691 14.4995C10.5114 14.6589 10.7149 14.75 10.9286 14.75C11.1422 14.75 11.3457 14.6589 11.488 14.4995L15.0595 10.4995Z"></path></g></svg> {$LANG.vmr_status|escape}</span><span class="val {if $status eq 'running'}val-green{else}text-danger{/if}" id="vmr_live_status_txt">{if $status eq 'running'}{$LANG.vmr_status_running|upper|escape}{elseif $status eq 'stopped' or $status eq 'shutdown'}{$LANG.vmr_status_stopped|upper|escape}{else}{$status|upper|escape}{/if}</span></div>
                                    <div class="info-row"><span class="lbl"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false" class="vmr-icon " width="24" height="24"><g fill="currentColor"><path d="M12 2C12.9441 2.0001 13.8219 2.46071 15.5771 3.38184L17.5771 4.43164C19.6806 5.53549 20.7561 6.0997 21.3613 7.07227C21.3751 7.09433 21.3891 7.11715 21.4023 7.13965C21.9997 8.15413 22 9.41671 22 11.9414V12.0586C22 14.5834 21.9997 15.8458 21.4023 16.8604C20.805 17.8747 19.7294 18.4394 17.5781 19.5684L15.5781 20.6182C13.8225 21.5395 12.9443 22 12 22V12L2.6377 7.07227C3.24293 6.09963 4.31839 5.5355 6.42188 4.43164L8.42188 3.38184C10.1775 2.46053 11.0557 2 12 2Z" opacity=".5"></path><path d="M17.5774 4.43152L15.5774 3.38197C13.8218 2.46066 12.944 2 11.9997 2C11.0554 2 10.1776 2.46066 8.42197 3.38197L6.42197 4.43152C4.31821 5.53552 3.24291 6.09982 2.6377 7.07264L11.9997 12L21.3617 7.07264C20.7564 6.09982 19.6811 5.53552 17.5774 4.43152Z" opacity=".5"></path><path d="M17.0166 8.65332L21.041 6.6416C21.1786 6.79744 21.2985 6.96157 21.4033 7.13965C21.5529 7.39367 21.665 7.66382 21.749 7.96484L17.75 9.96387V13C17.75 13.4142 17.4142 13.75 17 13.75C16.5859 13.7498 16.25 13.4141 16.25 13V10.7139L12.75 12.4639V21.9043C12.4932 21.9682 12.2488 22 12 22C11.8814 22 11.7639 21.9921 11.6455 21.9775C11.5936 21.9712 11.5416 21.9633 11.4893 21.9541C11.4815 21.9527 11.4736 21.9516 11.4658 21.9502C11.4324 21.9441 11.399 21.9369 11.3652 21.9297C11.3272 21.9215 11.2886 21.9139 11.25 21.9043C10.5321 21.7255 9.71471 21.2966 8.42188 20.6182L6.42188 19.5684C4.27056 18.4394 3.19502 17.8747 2.59766 16.8604C2.00026 15.8458 2 14.5834 2 12.0586V11.9414C2 9.41671 2.00028 8.15413 2.59766 7.13965C2.70253 6.96159 2.82237 6.79743 2.95996 6.6416L12 11.1621L15.3867 9.46875L6.32324 4.4834C6.35604 4.46618 6.38954 4.44912 6.42285 4.43164L7.91602 3.64746L17.0166 8.65332Z"></path></g></svg> {$LANG.vmr_package|escape}</span><span class="val">{$productName|escape}</span></div>
                                    <div class="info-row"><span class="lbl"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false" class="vmr-icon " width="24" height="24"><g fill="currentColor"><path d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z" opacity=".5"></path><path fill-rule="evenodd" d="M12 7.25C12.4142 7.25 12.75 7.58579 12.75 8V11.6893L15.0303 13.9697C15.3232 14.2626 15.3232 14.7374 15.0303 15.0303C14.7374 15.3232 14.2626 15.3232 13.9697 15.0303L11.4697 12.5303C11.329 12.3897 11.25 12.1989 11.25 12V8C11.25 7.58579 11.5858 7.25 12 7.25Z" clip-rule="evenodd"></path></g></svg> {$LANG.vmr_uptime|escape}</span><span class="val" id="vmr_uptime_val" style="color:#10B981;font-weight:700;">{$LANG.vmr_calculating|escape}</span></div>
                                </div>

                                <!-- Sağ Sütun -->
                                <div class="col-md-6 ps-md-3">
                                    <div class="info-row"><span class="lbl"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false" class="vmr-icon " width="24" height="24"><g fill="currentColor"><path fill-rule="evenodd" d="M2.02783 11.25C2.41136 6.07745 6.72957 2 12.0001 2C11.1693 2 10.4295 2.36421 9.82093 2.92113C9.21541 3.47525 8.70371 4.24878 8.28983 5.16315C7.87352 6.08292 7.55013 7.15868 7.33126 8.32611C7.1558 9.26194 7.04903 10.2485 7.01344 11.25H2.02783ZM2.02783 12.75H7.01344C7.04903 13.7515 7.1558 14.7381 7.33126 15.6739C7.55013 16.8413 7.87351 17.9171 8.28983 18.8368C8.70371 19.7512 9.21541 20.5247 9.82093 21.0789C10.4295 21.6358 11.1693 22 12.0001 22C6.72957 22 2.41136 17.9226 2.02783 12.75Z" clip-rule="evenodd"></path><path d="M12.0001 2C12.831 2 13.5708 2.36421 14.1793 2.92113C14.7849 3.47525 15.2966 4.24878 15.7104 5.16315C16.1267 6.08292 16.4501 7.15868 16.669 8.32612C16.8445 9.26194 16.9512 10.2485 16.9868 11.25H21.9724C21.5889 6.07745 17.2707 2 12.0001 2Z"></path><path d="M16.669 15.6739C16.4501 16.8413 16.1267 17.9171 15.7104 18.8368C15.2966 19.7512 14.7849 20.5247 14.1793 21.0789C13.5708 21.6358 12.831 22 12.0001 22C17.2707 22 21.5889 17.9226 21.9724 12.75H16.9868C16.9512 13.7515 16.8445 14.7381 16.669 15.6739Z"></path><g opacity=".5"><path d="M12.0002 3.39551C11.7252 3.39551 11.3699 3.51252 10.9568 3.89058C10.5406 4.27142 10.124 4.86831 9.7559 5.68153C9.39025 6.48936 9.09334 7.46456 8.88902 8.55435C8.72811 9.41258 8.62829 10.3223 8.59326 11.2502H15.4071C15.3721 10.3223 15.2723 9.41258 15.1113 8.55435C14.907 7.46457 14.6101 6.48937 14.2445 5.68153C13.8764 4.86831 13.4597 4.27142 13.0436 3.89058C12.6305 3.51252 12.2752 3.39551 12.0002 3.39551Z"></path><path d="M8.88902 15.446C9.09334 16.5358 9.39025 17.511 9.7559 18.3188C10.124 19.132 10.5406 19.7289 10.9568 20.1097C11.3699 20.4878 11.7252 20.6048 12.0002 20.6048C12.2752 20.6048 12.6305 20.4878 13.0436 20.1097C13.4597 19.7289 13.8764 19.132 14.2445 18.3188C14.6101 17.511 14.907 16.5358 15.1113 15.446C15.2723 14.5877 15.3721 13.678 15.4071 12.7502H8.59326C8.62829 13.678 8.72811 14.5877 8.88902 15.446Z"></path></g></g></svg> {$LANG.vmr_ip_address|escape}</span><span class="val" id="vmr_live_info_ip">{$ip|escape}</span></div>
                                    <div class="info-row"><span class="lbl"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false" class="vmr-icon " width="24" height="24"><g fill="currentColor"><g fill-rule="evenodd" clip-rule="evenodd" opacity=".5"><path d="M18.5 14C16.567 14 15 15.4584 15 17.2573C15 19.0422 16.1171 21.125 17.86 21.8698C18.2663 22.0434 18.7337 22.0434 19.14 21.8698C20.8829 21.125 22 19.0422 22 17.2573C22 15.4584 20.433 14 18.5 14Z"></path><path d="M5.5 2C3.567 2 2 3.45835 2 5.25732C2 7.04219 3.11708 9.12497 4.85997 9.86978C5.26626 10.0434 5.73374 10.0434 6.14003 9.86978C7.88292 9.12497 9 7.04219 9 5.25732C9 3.45835 7.433 2 5.5 2Z"></path></g><path d="M16.1318 4.25C18.8831 4.25 19.9295 7.84324 17.6084 9.32031L7.19727 15.9453C6.14222 16.6167 6.61765 18.25 7.86816 18.25H10.1895L9.96973 18.0303C9.6769 17.7374 9.6769 17.2626 9.96973 16.9697C10.2626 16.6768 10.7374 16.6769 11.0303 16.9697L12.5303 18.4697C12.8232 18.7626 12.8232 19.2374 12.5303 19.5303L11.0303 21.0303C10.7374 21.3231 10.2626 21.3231 9.96973 21.0303C9.6769 20.7374 9.6769 20.2626 9.96973 19.9697L10.1895 19.75H7.86816C5.11698 19.75 4.07057 16.1568 6.3916 14.6797L16.8027 8.05469C17.8578 7.38329 17.3824 5.75 16.1318 5.75H12C11.5858 5.74995 11.25 5.41418 11.25 5C11.25 4.58582 11.5858 4.25005 12 4.25H16.1318Z"></path><path d="M18.5 16.5C19.0523 16.5 19.5 16.9477 19.5 17.5C19.5 18.0523 19.0523 18.5 18.5 18.5C17.9477 18.5 17.5 18.0523 17.5 17.5C17.5 16.9477 17.9477 16.5 18.5 16.5Z"></path><path d="M5.5 4.5C6.05228 4.5 6.5 4.94772 6.5 5.5C6.5 6.05228 6.05228 6.5 5.5 6.5C4.94772 6.5 4.5 6.05228 4.5 5.5C4.5 4.94772 4.94772 4.5 5.5 4.5Z"></path></g></svg> {$LANG.vmr_gateway|escape}</span><span class="val">{$gateway|escape}</span></div>
                                    
                                    <div class="info-row">
                                        <span class="lbl"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false" class="vmr-icon " width="24" height="24"><g fill="currentColor"><path fill-rule="evenodd" d="M22 8.29344C22 11.7692 19.1708 14.5869 15.6807 14.5869C15.0439 14.5869 13.5939 14.4405 12.8885 13.8551L12.0067 14.7333C11.4883 15.2496 11.6283 15.4016 11.8589 15.652C11.9551 15.7565 12.0672 15.8781 12.1537 16.0505C12.1537 16.0505 12.8885 17.075 12.1537 18.0995C11.7128 18.6849 10.4783 19.5045 9.06754 18.0995L8.77362 18.3922C8.77362 18.3922 9.65538 19.4167 8.92058 20.4412C8.4797 21.0267 7.30403 21.6121 6.27531 20.5876L5.2466 21.6121C4.54119 22.3146 3.67905 21.9048 3.33616 21.6121L2.45441 20.7339C1.63143 19.9143 2.1115 19.0264 2.45441 18.6849L10.0963 11.0743C10.0963 11.0743 9.3615 9.90338 9.3615 8.29344C9.3615 4.81767 12.1907 2 15.6807 2C19.1708 2 22 4.81767 22 8.29344Z" clip-rule="evenodd" opacity=".5"></path><path d="M17.8853 8.29353C17.8853 9.50601 16.8984 10.4889 15.681 10.4889C14.4635 10.4889 13.4766 9.50601 13.4766 8.29353C13.4766 7.08105 14.4635 6.09814 15.681 6.09814C16.8984 6.09814 17.8853 7.08105 17.8853 8.29353Z"></path></g></svg> <span id="vmr_live_pass_lbl">{if $isWindows}{$LANG.vmr_admin_password|default:'Administrator Parolası'|escape}{else}{$LANG.vmr_root_password|escape}{/if}</span></span>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="val password-mask font-monospace" id="vmr_pass_val">••••••••</span>
                                            <button type="button" class="btn-credential-action" data-vmr-action="password" data-password="{$passToUse|escape}" title="{$LANG.vmr_show_hide_pass|escape}"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false" id="vmr_pass_icon" class="vmr-icon " width="24" height="24"><g fill="currentColor"><path d="M2 12C2 13.6394 2.42496 14.1915 3.27489 15.2957C4.97196 17.5004 7.81811 20 12 20C16.1819 20 19.028 17.5004 20.7251 15.2957C21.575 14.1915 22 13.6394 22 12C22 10.3606 21.575 9.80853 20.7251 8.70433C19.028 6.49956 16.1819 4 12 4C7.81811 4 4.97196 6.49956 3.27489 8.70433C2.42496 9.80853 2 10.3606 2 12Z" opacity=".5"></path><path fill-rule="evenodd" d="M8.25 12C8.25 9.92893 9.92893 8.25 12 8.25C14.0711 8.25 15.75 9.92893 15.75 12C15.75 14.0711 14.0711 15.75 12 15.75C9.92893 15.75 8.25 14.0711 8.25 12ZM9.75 12C9.75 10.7574 10.7574 9.75 12 9.75C13.2426 9.75 14.25 10.7574 14.25 12C14.25 13.2426 13.2426 14.25 12 14.25C10.7574 14.25 9.75 13.2426 9.75 12Z" clip-rule="evenodd"></path></g></svg></button>
                                            <button type="button" class="btn-credential-action" data-vmr-action="copy" data-copy="{$passToUse|escape}" title="{$LANG.vmr_copy|escape}"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false" class="vmr-icon " width="24" height="24"><g fill="currentColor"><path d="M6.59961 11.3974C6.59961 8.67119 6.59961 7.3081 7.44314 6.46118C8.28667 5.61426 9.64432 5.61426 12.3596 5.61426H15.2396C17.9549 5.61426 19.3125 5.61426 20.1561 6.46118C20.9996 7.3081 20.9996 8.6712 20.9996 11.3974V16.2167C20.9996 18.9429 20.9996 20.306 20.1561 21.1529C19.3125 21.9998 17.9549 21.9998 15.2396 21.9998H12.3596C9.64432 21.9998 8.28667 21.9998 7.44314 21.1529C6.59961 20.306 6.59961 18.9429 6.59961 16.2167V11.3974Z"></path><path d="M4.17157 3.17157C3 4.34315 3 6.22876 3 10V12C3 15.7712 3 17.6569 4.17157 18.8284C4.78913 19.446 5.6051 19.738 6.79105 19.8761C6.59961 19.0353 6.59961 17.8796 6.59961 16.2167V11.3974C6.59961 8.6712 6.59961 7.3081 7.44314 6.46118C8.28667 5.61426 9.64432 5.61426 12.3596 5.61426H15.2396C16.8915 5.61426 18.0409 5.61426 18.8777 5.80494C18.7403 4.61146 18.4484 3.79154 17.8284 3.17157C16.6569 2 14.7712 2 11 2C7.22876 2 5.34315 2 4.17157 3.17157Z" opacity=".5"></path></g></svg></button>
                                        </div>
                                    </div>

                                    <div class="info-row">
                                        <span class="lbl"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false" class="vmr-icon " width="24" height="24"><g fill="currentColor"><path d="M22.2324 19.4805C22.6562 19.4805 22.9999 19.8206 23 20.2402C23 20.66 22.6563 21 22.2324 21H1.76758C1.34373 21 1 20.66 1 20.2402C1.00013 19.8206 1.34381 19.4805 1.76758 19.4805H22.2324Z"></path><path d="M15.0703 14.4004C15.494 14.4005 15.8378 14.7406 15.8379 15.1602C15.8379 15.5798 15.494 15.9198 15.0703 15.9199H8.93066C8.50682 15.9199 8.16309 15.5799 8.16309 15.1602C8.16321 14.7405 8.5069 14.4004 8.93066 14.4004H15.0703Z"></path><path d="M3.69013 3.8904C2.79102 4.78079 2.79102 6.21386 2.79102 9.08V14.1467C2.79102 16.0574 2.79102 17.0128 3.39042 17.6064C3.98983 18.2 4.95457 18.2 6.88404 18.2H17.1166C19.0461 18.2 20.0108 18.2 20.6102 17.6064C21.2096 17.0128 21.2096 16.0574 21.2096 14.1467V9.08C21.2096 6.21386 21.2096 4.78079 20.3105 3.8904C19.4114 3 17.9643 3 15.0701 3H8.93055C6.03635 3 4.58924 3 3.69013 3.8904Z" opacity=".5"></path></g></svg> {$LANG.vmr_os|escape}</span>
                                        <div class="d-flex align-items-center" style="gap: 8px;">
                                            <span class="val fw-bold" id="vmr_live_os_name">{$osName|default:'Linux OS'|escape}</span>
                                            {if !empty($osImage)}
                                                <div class="os-logo-badge" id="vmr_os_badge_box">
                                                    <img src="{$osImage|escape}" referrerpolicy="no-referrer" id="vmr_live_os_img" alt="{$osName|escape}" class="os-logo-img" onerror="this.parentElement.style.display='none'; var ic=document.getElementById('vmr_live_os_icon'); if(ic) ic.style.display='inline-block';">
                                                </div>
                                                <svg id="vmr_live_os_icon" width="20" height="20" style="display:none;" class="vmr-icon " xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="5" y="3" width="14" height="13" rx="1"/><path d="M5 16 2 21h20l-3-5"/></svg>
                                            {else}
                                                <svg id="vmr_live_os_icon" width="20" height="20" class="vmr-icon " xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="5" y="3" width="14" height="13" rx="1"/><path d="M5 16 2 21h20l-3-5"/></svg>
                                            {/if}
                                        </div>
                                    </div>

                                    <div class="info-row"><span class="lbl"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false" class="vmr-icon " width="24" height="24"><g fill="currentColor"><path d="M9.96973 12.4697C10.1842 12.2553 10.5069 12.1906 10.7871 12.3066C11.0674 12.4227 11.25 12.6967 11.25 13V17C11.25 17.4142 10.9142 17.75 10.5 17.75C10.0858 17.75 9.75 17.4142 9.75 17V14.8105L9.53027 15.0303C9.23738 15.3232 8.76262 15.3232 8.46973 15.0303C8.17684 14.7374 8.17684 14.2626 8.46973 13.9697L9.96973 12.4697Z"></path><path fill-rule="evenodd" d="M14 12.25C14.9665 12.25 15.75 13.0335 15.75 14V16C15.75 16.9665 14.9665 17.75 14 17.75C13.0335 17.75 12.25 16.9665 12.25 16V14C12.25 13.0335 13.0335 12.25 14 12.25ZM14 13.75C13.8619 13.75 13.75 13.8619 13.75 14V16C13.75 16.1381 13.8619 16.25 14 16.25C14.1381 16.25 14.25 16.1381 14.25 16V14C14.25 13.8619 14.1381 13.75 14 13.75Z" clip-rule="evenodd"></path><path d="M17.04 2C17.4575 2.00005 17.7959 2.31006 17.7959 2.69238V4.15039C19.2467 4.25678 20.1997 4.5174 20.8994 5.1582C21.599 5.79899 21.8838 6.67149 22 8V9H2V8C2.11617 6.67149 2.40096 5.79899 3.10059 5.1582C3.80033 4.5174 4.75327 4.25678 6.2041 4.15039V2.69238C6.2041 2.31006 6.54248 2.00005 6.95996 2C7.37748 2 7.71582 2.31003 7.71582 2.69238V4.08887C8.3864 4.07696 9.13864 4.07715 9.98438 4.07715H14.0156C14.8614 4.07715 15.6136 4.07696 16.2842 4.08887V2.69238C16.2842 2.31003 16.6225 2 17.04 2Z"></path><path d="M22 14V12C22 11.161 21.9873 9.66527 21.9744 9H2.00586C1.99296 9.66527 2.00564 11.161 2.00564 12V14C2.00564 17.7712 2.00564 19.6569 3.17688 20.8284C4.34813 22 6.23321 22 10.0034 22H14.0023C17.7724 22 19.6575 22 20.8288 20.8284C22 19.6569 22 17.7712 22 14Z" opacity=".5"></path></g></svg> {$LANG.vmr_created_at|escape}</span><span class="val">{$createdAt|escape}</span></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sağ Kolon: Hizmet & Süre Kartı -->
                <div class="vmr-overview-side">
                    <div class="service-card-pro text-center">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false" class="vmr-icon bg-icon" width="24" height="24"><g fill="currentColor"><path d="M16.5 15C17.3284 15 18 15.6716 18 16.5C18 17.3284 17.3284 18 16.5 18C15.6716 18 15 17.3284 15 16.5C15 15.6716 15.6716 15 16.5 15Z"></path><path d="M17.04 2C17.4575 2.00005 17.7959 2.31006 17.7959 2.69238V4.15039C19.2467 4.25678 20.1997 4.5174 20.8994 5.1582C21.599 5.79899 21.8838 6.67149 22 8V9H2V8C2.11617 6.67149 2.40096 5.79899 3.10059 5.1582C3.80033 4.5174 4.75327 4.25678 6.2041 4.15039V2.69238C6.2041 2.31006 6.54248 2.00005 6.95996 2C7.37748 2 7.71582 2.31003 7.71582 2.69238V4.08887C8.3864 4.07696 9.13864 4.07715 9.98438 4.07715H14.0156C14.8614 4.07715 15.6136 4.07696 16.2842 4.08887V2.69238C16.2842 2.31003 16.6225 2 17.04 2Z"></path><path d="M22 14V12C22 11.161 21.9873 9.66527 21.9744 9H2.00586C1.99296 9.66527 2.00564 11.161 2.00564 12V14C2.00564 17.7712 2.00564 19.6569 3.17688 20.8284C4.34813 22 6.23321 22 10.0034 22H14.0023C17.7724 22 19.6575 22 20.8288 20.8284C22 19.6569 22 17.7712 22 14Z" opacity=".5"></path></g></svg>
                        <div class="svc-pro-body">
                            <div class="time-label text-center mb-2" style="letter-spacing:1px;">{$LANG.vmr_time_remaining_label|escape}</div>
                            <div class="time-big text-center my-2">{if $hasDueDate}{$daysRemaining|escape} <span style="font-size:22.4px;font-weight:400;color:var(--secondary);">{$LANG.vmr_days|escape}</span>{elseif $isFreeService}<span style="font-size:22.4px;">{$LANG.vmr_no_expiry|escape}</span>{else}—{/if}</div>
                            <div class="pro-progress mx-auto" style="max-width:280px;">
                                <div class="pro-fill" style="width:{$progressPercent|escape}%;"></div>
                            </div>
                            
                            <div class="svc-dates-container">
                                <div class="svc-date-box"><span class="svc-date-lbl">{$LANG.vmr_reg_date|escape}</span><strong class="svc-date-val">{$regDate|escape}</strong></div>
                                <div class="svc-date-divider"></div>
                                <div class="svc-date-box"><span class="svc-date-lbl">{$LANG.vmr_due_date|escape}</span><strong class="svc-date-val">{$nextDueDate|escape}</strong></div>
                            </div>
                        </div>

                        <div class="svc-pro-footer">
                            <div><div class="text-secondary small mb-1">{$LANG.vmr_renewal_price|escape}</div><div class="price-tag">{$amount|escape} <small style="font-size:14.4px;font-weight:400;color:var(--secondary);">{$currencyCode|escape}</small></div></div>
                            <a href="clientarea.php?action=invoices" class="btn-renew-pro">{$LANG.vmr_go_to_invoice|escape} <svg class="vmr-icon " width="24" height="24" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M4 12h16m-6-6 6 6-6 6"/></svg></a>
                        </div>
                    </div>

                    <!-- Hızlı Aksiyon Butonları -->
                    <div class="mb-4">
                        <div class="action-item" onclick="vmrShowTab('settings', document.getElementById('vmr-nav-settings'))">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false" class="vmr-icon " style="color:var(--primary);" width="24" height="24"><g fill="currentColor"><path d="M2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2C16.714 2 19.0711 2 20.5355 3.46447C22 4.92893 22 7.28595 22 12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12Z" opacity=".5"></path><path fill-rule="evenodd" d="M11.663 11.25C11.3245 9.81665 10.0368 8.75 8.5 8.75C6.70507 8.75 5.25 10.2051 5.25 12C5.25 13.7949 6.70507 15.25 8.5 15.25C10.0368 15.25 11.3245 14.1834 11.663 12.75H14.75V13.5C14.75 13.9142 15.0858 14.25 15.5 14.25C15.9142 14.25 16.25 13.9142 16.25 13.5V12.75H17C17.1381 12.75 17.25 12.8619 17.25 13V14C17.25 14.4142 17.5858 14.75 18 14.75C18.4142 14.75 18.75 14.4142 18.75 14V13C18.75 12.0335 17.9665 11.25 17 11.25H11.663ZM8.5 10.25C7.5335 10.25 6.75 11.0335 6.75 12C6.75 12.9665 7.5335 13.75 8.5 13.75C9.4665 13.75 10.25 12.9665 10.25 12C10.25 11.0335 9.4665 10.25 8.5 10.25Z" clip-rule="evenodd"></path></g></svg>
                            <div><div class="fw-bold text-dark small">{$LANG.vmr_quick_pass_title|escape}</div><div class="text-muted" style="font-size:12px;">{$LANG.vmr_quick_pass_desc|escape}</div></div>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false" class="vmr-icon ms-auto text-muted" width="24" height="24"><path fill="currentColor" d="M15.8351 11.6296L9.20467 5.1999C8.79094 4.79869 8 5.04189 8 5.5703L8 18.4297C8 18.9581 8.79094 19.2013 9.20467 18.8001L15.8351 12.3704C16.055 12.1573 16.0549 11.8427 15.8351 11.6296Z"></path></svg>
                        </div>

                        <div class="action-item" onclick="vmrShowTab('settings', document.getElementById('vmr-nav-settings'))">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false" class="vmr-icon " style="color:#dc3545;" width="24" height="24"><g fill="currentColor"><path d="M12 3C9.68925 3 8.23007 5.58716 5.31171 10.7615L4.94805 11.4063C2.52291 15.7061 1.31034 17.856 2.40626 19.428C3.50217 21 6.21356 21 11.6363 21H12.3637C17.7864 21 20.4978 21 21.5937 19.428C22.6897 17.856 21.4771 15.7061 19.0519 11.4063L18.6883 10.7615C15.7699 5.58716 14.3107 3 12 3Z" opacity=".5"></path><path d="M12 7.25C12.4142 7.25 12.75 7.58579 12.75 8V13C12.75 13.4142 12.4142 13.75 12 13.75C11.5858 13.75 11.25 13.4142 11.25 13V8C11.25 7.58579 11.5858 7.25 12 7.25Z"></path><path d="M12 17C12.5523 17 13 16.5523 13 16C13 15.4477 12.5523 15 12 15C11.4477 15 11 15.4477 11 16C11 16.5523 11.4477 17 12 17Z"></path></g></svg>
                            <div><div class="fw-bold text-dark small">{$LANG.vmr_quick_reinstall_title|escape}</div><div class="text-muted" style="font-size:12px;">{$LANG.vmr_quick_reinstall_desc|escape}</div></div>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false" class="vmr-icon ms-auto text-muted" width="24" height="24"><path fill="currentColor" d="M15.8351 11.6296L9.20467 5.1999C8.79094 4.79869 8 5.04189 8 5.5703L8 18.4297C8 18.9581 8.79094 19.2013 9.20467 18.8001L15.8351 12.3704C16.055 12.1573 16.0549 11.8427 15.8351 11.6296Z"></path></svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 2: GRAFİKLER (GRAPHICS / CHARTS) -->
        <div id="vmr-tab-graphics" class="vmr-tab-content" style="display:none;">
            <div class="content-area">
                <div class="graph-toolbar">
                    <div class="filter-group">
                        <button type="button" class="filter-btn" onclick="vmrSetFilter('hourly', this)">{$LANG.vmr_hourly|escape}</button>
                        <button type="button" class="filter-btn active" onclick="vmrSetFilter('daily', this)">{$LANG.vmr_daily|escape}</button>
                        <button type="button" class="filter-btn" onclick="vmrSetFilter('weekly', this)">{$LANG.vmr_weekly|escape}</button>
                    </div>
                    <button type="button" class="refresh-btn" onclick="vmrRefreshCharts(this)" title="{$LANG.vmr_tab_graphics|escape}"><svg width="20" height="20" class="vmr-icon " xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 7v5h-5M4 17v-5h5M20 12a8 8 0 0 0-14-5m-2 5a8 8 0 0 0 14 5"/></svg></button>
                </div>

                <div class="charts-container">
                    <!-- CPU Chart -->
                    <div class="chart-card">
                        <div class="chart-header">
                            <div class="chart-title"><svg style="color:var(--primary);font-size:19.2px;" class="vmr-icon " width="24" height="24" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="3" width="18" height="7" rx="2"/><rect x="3" y="14" width="18" height="7" rx="2"/><path d="M7 6h.1m0 11h.1m4-11h6m-6 11h6"/></svg> {$LANG.vmr_cpu_usage|escape}</div>
                            <span class="chart-badge" id="vmr-cpu-badge">Canlı: %0</span>
                        </div>
                        <div class="chart-body"><canvas id="vmrCpuChart"></canvas></div>
                    </div>

                    <!-- RAM Chart -->
                    <div class="chart-card">
                        <div class="chart-header">
                            <div class="chart-title"><svg style="color:#3B82F6;font-size:19.2px;" class="vmr-icon " width="24" height="24" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><ellipse cx="12" cy="5" rx="8" ry="3"/><path d="M4 5v14c0 4 16 4 16 0V5M4 12c0 4 16 4 16 0"/></svg> {$LANG.vmr_ram_usage|escape}</div>
                            <span class="chart-badge" id="vmr-ram-badge">{$ramGb|escape} GB Kapasite</span>
                        </div>
                        <div class="chart-body"><canvas id="vmrRamChart"></canvas></div>
                    </div>

                    <!-- Network Chart -->
                    <div class="chart-card">
                        <div class="chart-header">
                            <div class="chart-title"><svg style="color:#10B981;font-size:19.2px;" class="vmr-icon " width="24" height="24" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"/><ellipse cx="12" cy="12" rx="4" ry="9"/><path d="M3 12h18"/></svg> {$LANG.vmr_net_traffic|escape}</div>
                            <span class="chart-badge" id="vmr-net-badge">{if $netRateMbps > 0}{$netRateMbps|escape} Mbps{else}1.0 Gbps Hat{/if}</span>
                        </div>
                        <div class="chart-body"><canvas id="vmrNetChart"></canvas></div>
                    </div>

                    <!-- Disk Chart -->
                    <div class="chart-card">
                        <div class="chart-header">
                            <div class="chart-title"><svg style="color:#64748B;font-size:19.2px;" class="vmr-icon " width="24" height="24" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="3" width="18" height="7" rx="2"/><rect x="3" y="14" width="18" height="7" rx="2"/><path d="M7 6h.1m0 11h.1m4-11h6m-6 11h6"/></svg> {$LANG.vmr_disk_io|escape}</div>
                            <span class="chart-badge" id="vmr-disk-badge">{$diskGb|escape} GB NVMe</span>
                        </div>
                        <div class="chart-body"><canvas id="vmrDiskChart"></canvas></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 3: ANLIK GÖRÜNTÜLER (SNAPSHOTS) -->
        <div id="vmr-tab-snapshots" class="vmr-tab-content" style="display:none;">
            <div class="info-card" style="padding:28px;">
                <div id="vmr-snapshot-alert" class="alert-box success mb-3" style="display:{if $success && ($smarty.get.vmr_msg eq 'snapshot_created' || $smarty.get.vmr_msg eq 'snapshot_deleted' || $smarty.get.vmr_msg eq 'snapshot_rollbacked')}flex{else}none{/if};">
                    <svg width="22" height="22" class="vmr-icon " xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/></svg>
                    <div id="vmr-snapshot-alert-text">{$success|escape}</div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                    <div>
                        <h5 class="fw-bold text-dark mb-1" style="font-size:18.4px;">{$LANG.vmr_snapshots_title|escape}</h5>
                        <p class="text-secondary small m-0">{$LANG.vmr_snapshots_desc|escape}</p>
                    </div>
                    <button type="button" class="btn-renew-pro" style="background:var(--primary);" onclick="var el = document.getElementById('vmr-snapshot-create-box'); el.style.display = (el.style.display === 'none' ? 'block' : 'none');"><svg class="vmr-icon " width="24" height="24" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3 7h4l2-3h6l2 3h4v13H3z"/><circle cx="12" cy="13" r="4"/></svg> {$LANG.vmr_create_snapshot_btn|escape}</button>
                </div>

                <!-- Snapshot Oluşturma Kutusu -->
                <div id="vmr-snapshot-create-box" style="display:none; background:#F8FAFC; border:1px solid #E2E8F0; border-radius:12px; padding:20px; margin-bottom:24px;">
                    <h6 class="fw-bold text-dark mb-3" style="font-size:15.2px;"><svg class="vmr-icon me-1 text-primary" width="24" height="24" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3 7h4l2-3h6l2 3h4v13H3z"/><circle cx="12" cy="13" r="4"/></svg> {$LANG.vmr_create_snapshot_btn|escape}</h6>
                    <form method="post" id="vmr-snapshot-create-form" onsubmit="return vmrCreateSnapshot(event, this);">
                        <input type="hidden" name="token" value="{$csrfToken|escape}">
                        <input type="hidden" name="vmrobot_action" value="create_snapshot">
                        <div class="row g-3">
                            <div class="col-md-5">
                                <label class="form-label small fw-bold text-secondary">{$LANG.vmr_snapshot_name|escape} *</label>
                                <input type="text" name="vmr_snapshot_name" placeholder="snap_{$smarty.now|escape}" class="form-control-custom" pattern="[A-Za-z0-9_\-]+" title="Sadece harf, rakam ve alt çizgi" required>
                            </div>
                            <div class="col-md-7">
                                <label class="form-label small fw-bold text-secondary">{$LANG.vmr_snapshot_desc_label|escape}</label>
                                <input type="text" name="vmr_snapshot_desc" placeholder="Örn: Güncelleme öncesi yedek" maxlength="200" class="form-control-custom">
                            </div>
                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="vmr_snapshot_ram" value="1" id="vmr_snap_ram">
                                    <label class="form-check-label small text-secondary" for="vmr_snap_ram">
                                        {$LANG.vmr_snapshot_ram_label|escape}
                                    </label>
                                </div>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn-action-primary"><svg class="vmr-icon " width="24" height="24" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/></svg> {$LANG.vmr_create_snapshot_btn|escape}</button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="table-responsive">
                    <table class="table table-custom">
                        <thead>
                            <tr>
                                <th>{$LANG.vmr_snapshot_name|escape}</th>
                                <th>{$LANG.vmr_activity_details|escape}</th>
                                <th>{$LANG.vmr_backup_type|escape}</th>
                                <th>{$LANG.vmr_snapshot_date|escape}</th>
                                <th style="text-align:right;">{$LANG.vmr_backup_actions|escape}</th>
                            </tr>
                        </thead>
                        <tbody id="vmr-snapshots-tbody">
                            {if !empty($snapshots)}
                                {foreach from=$snapshots item=sn}
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="snap-icon-box">
                                                    <svg class="vmr-icon " width="24" height="24" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3 7h4l2-3h6l2 3h4v13H3z"/><circle cx="12" cy="13" r="4"/></svg>
                                                </div>
                                                <strong class="text-dark">{$sn.name|escape}</strong>
                                            </div>
                                        </td>
                                        <td>
                                            {if $sn.description}
                                                <span class="text-secondary">{$sn.description|escape}</span>
                                            {else}
                                                <span class="text-muted small">-</span>
                                            {/if}
                                        </td>
                                        <td>
                                            {if $sn.with_memory}
                                                <span class="badge-snap-ram"><svg class="vmr-icon " width="24" height="24" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="3" width="18" height="7" rx="2"/><rect x="3" y="14" width="18" height="7" rx="2"/><path d="M7 6h.1m0 11h.1m4-11h6m-6 11h6"/></svg> RAM + Disk</span>
                                            {else}
                                                <span class="badge-snap-disk"><svg class="vmr-icon " width="24" height="24" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="3" width="18" height="7" rx="2"/><rect x="3" y="14" width="18" height="7" rx="2"/><path d="M7 6h.1m0 11h.1m4-11h6m-6 11h6"/></svg> Sadece Disk</span>
                                            {/if}
                                        </td>
                                        <td><span class="text-secondary font-monospace small">{$sn.date|escape}</span></td>
                                        <td style="text-align:right;">
                                            <button type="button" class="btn-snap-rollback" title="{$LANG.vmr_snapshot_rollback_btn|escape}" data-vmr-action="rollback_snapshot" data-id="{$sn.name|escape}"><svg class="vmr-icon " width="24" height="24" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l-3 2"/></svg> {$LANG.vmr_snapshot_rollback_btn|escape}</button>
                                            <button type="button" class="btn-snap-delete" style="margin-left:4px;" title="{$LANG.vmr_snapshot_delete_btn|escape}" data-vmr-action="delete_snapshot" data-id="{$sn.name|escape}"><svg class="vmr-icon " width="24" height="24" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3 6h18M8 6V3h8v3M5 6l1 15h12l1-15M9 10v7m6-7v7"/></svg></button>
                                        </td>
                                    </tr>
                                {/foreach}
                            {else}
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-secondary">
                                        <svg width="32" height="32" class="vmr-icon d-block mx-auto mb-2 text-muted" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3 7h4l2-3h6l2 3h4v13H3z"/><circle cx="12" cy="13" r="4"/></svg>
                                        {$LANG.vmr_no_snapshots_found|escape}
                                    </td>
                                </tr>
                            {/if}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- TAB 4: YEDEKLER (BACKUPS) -->
        <div id="vmr-tab-backups" class="vmr-tab-content" style="display:none;">
            <div class="info-card" style="padding:28px;">
                <div id="vmr-backup-alert" class="alert-box success mb-3" style="display:{if $success && ($smarty.get.vmr_msg eq 'backup_created' || $smarty.get.vmr_msg eq 'backup_deleted' || $smarty.get.vmr_msg eq 'backup_restored' || $smarty.get.vmr_msg eq 'schedule_run' || $smarty.get.vmr_msg eq 'target_refreshed')}flex{else}none{/if};">
                    <svg width="22" height="22" class="vmr-icon " xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/></svg>
                    <div id="vmr-backup-alert-text">{$success|escape}</div>
                </div>

                <div id="vmr-backup-status-banner" class="alert-box error mb-3" style="display:{if !$backupConfigured}flex{else}none{/if};">
                    <svg width="22" height="22" class="vmr-icon " xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"/><path d="M12 8v5m0 3.5v.1"/></svg>
                    <div id="vmr-backup-status-banner-text">{if !$backupConfigured}{$LANG.vmr_backup_target_unconfigured|default:'Bu ürün için yedekleme hedefi tanımlanmamış; yeni yedek oluşturulamaz.'|escape}{/if}</div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                    <div>
                        <h5 class="fw-bold text-dark mb-1" style="font-size:18.4px;">{$LANG.vmr_backups_title|escape}</h5>
                        <p class="text-secondary small m-0">{$LANG.vmr_backups_desc|escape}</p>
                    </div>
                    <form method="post" id="vmr-backup-create-form" style="display:inline-flex; align-items:center; gap:8px;" onsubmit="return vmrCreateBackup(event, this);">
                        <input type="hidden" name="token" value="{$csrfToken|escape}">
                        <input type="hidden" name="vmrobot_action" value="create_backup">
                        <input type="hidden" name="vmrobot_ajax" value="create_backup">
                        {if !empty($backupTargets)}
                            <select name="vmr_backup_target" id="vmr_backup_target_select" class="form-select-sm border rounded px-2 py-1" style="font-size:13.6px; min-width:140px; max-width:220px; background:#FFFFFF; font-weight:500; height:36px; cursor:pointer;">
                                {foreach from=$backupTargets item=tgt}
                                    <option value="{$tgt.id|escape}">{$tgt.label|escape} ({if $tgt.kind eq 'gdrive'}Google Drive{elseif $tgt.kind eq 'hetzner'}Hetzner Box{elseif $tgt.kind eq 'nas'}NAS NFS{elseif $tgt.kind eq 'pbs'}PBS{elseif $tgt.kind eq 's3'}S3 Cloud{else}Yerel{/if})</option>
                                {/foreach}
                            </select>
                        {else}
                            <input type="hidden" name="vmr_backup_target" value="local">
                        {/if}
                        <button type="submit" id="vmr-backup-create-btn" class="btn-renew-pro" style="background:var(--primary);" {if !$backupConfigured}disabled{/if}><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false" class="vmr-icon " width="24" height="24"><g fill="currentColor"><path fill-rule="evenodd" d="M22 14.3529C22 17.4717 19.4416 20 16.2857 20H10.4995C9.55792 18.7465 9 17.1884 9 15.5C9 11.3579 12.3579 8 16.5 8C17.009 8 17.5062 8.05071 17.9868 8.14736C18.0649 8.42841 18.1216 8.71822 18.1551 9.01498C20.393 9.78024 22 11.8811 22 14.3529Z" clip-rule="evenodd" opacity=".5"></path><path d="M12.4762 4C9.32028 4 6.7619 6.52827 6.7619 9.64706C6.7619 10.3369 6.88706 10.9978 7.11616 11.6089C6.8475 11.5567 6.56983 11.5294 6.28571 11.5294C3.91878 11.5294 2 13.4256 2 15.7647C2 18.1038 3.91878 20 6.28571 20H10.4995C9.55792 18.7465 9 17.1884 9 15.5C9 11.3579 12.3579 8 16.5 8C17.009 8 17.5062 8.05071 17.9868 8.14736C17.9721 8.09441 17.9566 8.04178 17.9403 7.98948C17.2237 5.67956 15.0484 4 12.4762 4Z"></path></g></svg> {$LANG.vmr_create_backup_btn|escape}</button>
                    </form>
                </div>

                <div class="table-responsive">
                    <table class="table table-custom">
                        <thead><tr><th>{$LANG.vmr_backup_target|escape}</th><th>{$LANG.vmr_backup_type|escape}</th><th>{$LANG.vmr_backup_size|escape}</th><th>{$LANG.vmr_backup_date|escape}</th><th>{$LANG.vmr_backup_status|escape}</th><th style="text-align:right;">{$LANG.vmr_backup_actions|escape}</th></tr></thead>
                        <tbody id="vmr-backups-tbody">
                            {if !empty($backups)}
                                {foreach from=$backups item=bk}
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="snap-icon-box" style="background:#EEF2FF; color:#4F46E5; border-color:#C7D2FE;">
                                                    <svg class="vmr-icon " width="24" height="24" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><ellipse cx="12" cy="5" rx="8" ry="3"/><path d="M4 5v14c0 4 16 4 16 0V5M4 12c0 4 16 4 16 0"/></svg>
                                                </div>
                                                <strong class="text-dark">{$bk.target|escape}</strong>
                                            </div>
                                        </td>
                                        <td>{$bk.name|escape}</td>
                                        <td><span class="badge bg-light text-dark border font-monospace">{$bk.size|escape}</span></td>
                                        <td><span class="text-secondary font-monospace small">{$bk.date|escape}</span></td>
                                        <td><span class="badge-status-success"><svg class="vmr-icon " width="24" height="24" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/></svg> {$bk.status_label|escape}</span></td>
                                        <td style="text-align:right;">
                                            {if $bk.id && $bk.manageable}
                                                <button type="button" class="btn-snap-rollback" title="{$LANG.vmr_backup_restore_btn|escape}" data-vmr-action="restore_backup" data-id="{$bk.id|escape}"><svg class="vmr-icon " width="24" height="24" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 7v5h-5M4 17v-5h5M20 12a8 8 0 0 0-14-5m-2 5a8 8 0 0 0 14 5"/></svg> {$LANG.vmr_backup_restore_btn|escape}</button>
                                                <button type="button" class="btn-snap-delete" style="margin-left:4px;" title="{$LANG.vmr_backup_delete_btn|escape}" data-vmr-action="delete_backup" data-id="{$bk.id|escape}"><svg class="vmr-icon " width="24" height="24" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3 6h18M8 6V3h8v3M5 6l1 15h12l1-15M9 10v7m6-7v7"/></svg></button>
                                            {else}
                                                -
                                            {/if}
                                        </td>
                                    </tr>
                                {/foreach}
                            {else}
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-secondary">
                                        <svg width="32" height="32" class="vmr-icon d-block mx-auto mb-2 text-muted" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><ellipse cx="12" cy="5" rx="8" ry="3"/><path d="M4 5v14c0 4 16 4 16 0V5M4 12c0 4 16 4 16 0"/></svg>
                                        {$LANG.vmr_no_backups_found|escape}
                                    </td>
                                </tr>
                            {/if}
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

        <!-- TAB 5: AĞ & REVERSE DNS (NETWORK & RDNS) -->
        <div id="vmr-tab-network" class="vmr-tab-content" style="display:none;">
            <!-- Çoklu IP ve Ağ Yapılandırması Tablosu -->
            <div class="info-card mb-4" style="padding:28px;">
                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                    <div>
                        <h5 class="fw-bold text-dark mb-1" style="font-size:18.4px;">{$LANG.vmr_ip_management_title|escape}</h5>
                        <p class="text-secondary small m-0">{$LANG.vmr_ip_management_desc|escape}</p>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-custom">
                        <thead>
                            <tr>
                                <th>{$LANG.vmr_ip_address|escape}</th>
                                <th>{$LANG.vmr_ip_type|escape}</th>
                                <th>{$LANG.vmr_ip_subnet|escape}</th>
                                <th>{$LANG.vmr_ip_gateway|escape}</th>
                                <th>{$LANG.vmr_ip_rdns_ptr|escape}</th>
                                <th style="text-align:right;">{$LANG.vmr_backup_actions|escape}</th>
                            </tr>
                        </thead>
                        <tbody id="vmr-ip-addresses-tbody">
                            {if !empty($ipAddresses)}
                                {foreach from=$ipAddresses item=ipItem}
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="snap-icon-box" style="background:#ECFDF5; color:#10B981; border-color:#A7F3D0;">
                                                    <svg class="vmr-icon " width="24" height="24" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"/><ellipse cx="12" cy="12" rx="4" ry="9"/><path d="M3 12h18"/></svg>
                                                </div>
                                                <strong class="text-dark font-monospace">{$ipItem.ip|escape}</strong>
                                            </div>
                                        </td>
                                        <td>
                                            {if $ipItem.type eq 'primary'}
                                                <span class="badge" style="background:#EEF2FF; color:#4F46E5; border:1px solid #C7D2FE; font-weight:600;"><svg class="vmr-icon " width="24" height="24" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m12 2 3 6 7 1-5 5 1 7-6-3-6 3 1-7-5-5 7-1z"/></svg> {$LANG.vmr_ip_type_primary|escape}</span>
                                            {else}
                                                <span class="badge bg-light text-secondary border font-weight-normal">{$LANG.vmr_ip_type_secondary|escape}</span>
                                            {/if}
                                        </td>
                                        <td><span class="text-secondary font-monospace small">{$ipItem.subnet|escape|default:'255.255.255.0'}</span></td>
                                        <td><span class="text-secondary font-monospace small">{$ipItem.gateway|escape|default:$gateway}</span></td>
                                        <td>
                                            {if $ipItem.ptr}
                                                <span class="badge" style="background:#F0FDF4; color:#15803D; border:1px solid #BBF7D0; font-family:monospace; font-size:13.6px;"><svg class="vmr-icon " width="24" height="24" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m9 8 3-3a5 5 0 0 1 7 7l-3 3m-1 1-3 3a5 5 0 0 1-7-7l3-3m1 6 6-6"/></svg> {$ipItem.ptr|escape}</span>
                                            {else}
                                                <span class="text-muted small">Tanımlanmadı</span>
                                            {/if}
                                        </td>
                                        <td style="text-align:right;">
                                            <button type="button" class="btn-snap-rollback" title="{$LANG.vmr_edit_ptr_btn|escape}" {if empty($ipItem.id) or !$ipItem.manageable}disabled{/if} data-vmr-action="ptr" data-ip="{$ipItem.ip|escape}" data-id="{$ipItem.id|escape}" data-ptr="{$ipItem.ptr|escape}">
                                                <svg class="vmr-icon " width="24" height="24" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m3 17 12-12 4 4L7 21H3zM13 7l4 4"/></svg> {$LANG.vmr_edit_ptr_btn|escape}
                                            </button>
                                        </td>
                                    </tr>
                                {/foreach}
                            {else}
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="snap-icon-box" style="background:#ECFDF5; color:#10B981; border-color:#A7F3D0;">
                                                <svg class="vmr-icon " width="24" height="24" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"/><ellipse cx="12" cy="12" rx="4" ry="9"/><path d="M3 12h18"/></svg>
                                            </div>
                                            <strong class="text-dark font-monospace">{$ip|escape}</strong>
                                        </div>
                                    </td>
                                    <td><span class="badge" style="background:#EEF2FF; color:#4F46E5; border:1px solid #C7D2FE;"><svg class="vmr-icon " width="24" height="24" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m12 2 3 6 7 1-5 5 1 7-6-3-6 3 1-7-5-5 7-1z"/></svg> {$LANG.vmr_ip_type_primary|escape}</span></td>
                                    <td><span class="text-secondary font-monospace small">255.255.255.0</span></td>
                                    <td><span class="text-secondary font-monospace small">{$gateway|escape}</span></td>
                                    <td>
                                        {if $rdns and $rdns.ptr}
                                            <span class="badge" style="background:#F0FDF4; color:#15803D; border:1px solid #BBF7D0; font-family:monospace;"><svg class="vmr-icon " width="24" height="24" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m9 8 3-3a5 5 0 0 1 7 7l-3 3m-1 1-3 3a5 5 0 0 1-7-7l3-3m1 6 6-6"/></svg> {$rdns.ptr|escape}</span>
                                        {else}
                                            <span class="text-muted small">Tanımlanmadı</span>
                                        {/if}
                                    </td>
                                    <td style="text-align:right;">
                                        <button type="button" class="btn-snap-rollback" title="{$LANG.vmr_edit_ptr_btn|escape}" {if !$rdns or empty($rdns.address)}disabled{/if} data-vmr-action="ptr" data-ip="{$ip|escape}" data-id="{if $rdns and $rdns.address}{$rdns.address|escape}{else}{$ip|escape}{/if}" data-ptr="{if $rdns}{$rdns.ptr|escape}{/if}">
                                            <svg class="vmr-icon " width="24" height="24" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m3 17 12-12 4 4L7 21H3zM13 7l4 4"/></svg> {$LANG.vmr_edit_ptr_btn|escape}
                                        </button>
                                    </td>
                                </tr>
                            {/if}
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- PTR Düzenleme Formu & Proxmox Altyapı Kartı -->
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="info-card" style="padding:24px;height:100%;">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <svg width="24" height="24" style="color:#10B981;" class="vmr-icon " xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m9 8 3-3a5 5 0 0 1 7 7l-3 3m-1 1-3 3a5 5 0 0 1-7-7l3-3m1 6 6-6"/></svg>
                            <h5 class="fw-bold text-dark m-0" style="font-size:16.8px;">{$LANG.vmr_rdns_title|escape}</h5>
                        </div>
                        <p class="text-secondary small mb-3">{$LANG.vmr_rdns_desc|escape}</p>
                        
                        {if $rdns and !empty($rdns.address)}
                            <form method="post" id="vmr-rdns-form">
                                <input type="hidden" name="token" value="{$csrfToken|escape}">
                                <input type="hidden" name="vmrobot_action" value="update_rdns">
                                <input type="hidden" name="vmr_rdns_address" id="vmr_rdns_address_input" value="{if $rdns and $rdns.address}{$rdns.address|escape}{else}{$ip|escape}{/if}">
                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-secondary">{$LANG.vmr_rdns_ip|escape}</label>
                                    <input type="text" id="vmr_rdns_ip_display" value="{$ip|escape}" class="form-control-custom" readonly style="background:#F1F5F9; cursor:not-allowed;">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-secondary">{$LANG.vmr_rdns_ptr|escape}</label>
                                    <input type="text" name="vmr_rdns_ptr" id="vmr_rdns_ptr_input" value="{if $rdns}{$rdns.ptr|escape}{/if}" placeholder="{$LANG.vmr_rdns_ptr_placeholder|escape}" required class="form-control-custom">
                                </div>
                                <button type="submit" class="btn-action-primary"><svg class="vmr-icon " width="24" height="24" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/></svg> {$LANG.vmr_rdns_update_btn|escape}</button>
                            </form>
                        {else}
                            <div class="alert alert-secondary small m-0">
                                <svg class="vmr-icon me-1" width="24" height="24" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"/><path d="M12 11v6m0-10v.1"/></svg> {if $rdnsUnavailableReason}{$rdnsUnavailableReason|escape}{else}{$LANG.vmr_rdns_not_assigned|escape}{/if}
                            </div>
                        {/if}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-card" style="padding:24px;height:100%;">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <svg width="24" height="24" style="color:var(--primary);" class="vmr-icon " xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="3" width="18" height="7" rx="2"/><rect x="3" y="14" width="18" height="7" rx="2"/><path d="M7 6h.1m0 11h.1m4-11h6m-6 11h6"/></svg>
                            <h5 class="fw-bold text-dark m-0" style="font-size:16.8px;">{$LANG.vmr_proxmox_specs_title|escape}</h5>
                        </div>
                        <ul class="list-group list-group-flush small">
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                                <span class="text-secondary">{$LANG.vmr_ip_address|escape}</span>
                                <strong class="font-monospace">{$ip|escape}</strong>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                                <span class="text-secondary">{$LANG.vmr_gateway|escape}</span>
                                <strong class="font-monospace">{$gateway|escape}</strong>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                                <span class="text-secondary">{$LANG.vmr_proxmox_node|escape}</span>
                                <strong class="badge bg-light text-dark border">{$node|escape}</strong>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                                <span class="text-secondary">{$LANG.vmr_proxmox_bridge|escape}</span>
                                <strong class="font-monospace">{$networkBridge|default:'vmbr0'|escape}</strong>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 6: İŞLEM GEÇMİŞİ (ACTIVITY LOGS) -->
        <div id="vmr-tab-activity" class="vmr-tab-content" style="display:none;">
            <div class="info-card" style="padding:28px;">
                <div class="mb-4">
                    <h5 class="fw-bold text-dark mb-1" style="font-size:18.4px;">{$LANG.vmr_activity_title|escape}</h5>
                    <p class="text-secondary small m-0">{$LANG.vmr_activity_desc|escape}</p>
                </div>

                <div class="table-responsive">
                    <table class="table table-custom">
                        <thead>
                            <tr>
                                <th>{$LANG.vmr_activity_action|escape}</th>
                                <th>{$LANG.vmr_activity_details|escape}</th>
                                <th>{$LANG.vmr_activity_ip|escape}</th>
                                <th>{$LANG.vmr_activity_date|escape}</th>
                                <th>{$LANG.vmr_status|escape}</th>
                            </tr>
                        </thead>
                        <tbody id="vmr-activity-tbody">
                            {if !empty($activityLogs)}
                                {foreach from=$activityLogs item=log}
                                    <tr>
                                        <td>
                                            <div class="log-action-item">
                                                <div class="log-icon-box" style="background:{if $log.status eq 'danger'}#FEF2F2{elseif $log.status eq 'warning'}#FFFBEB{else}#F1F5F9{/if}; color:{$log.icon_color|default:'#0F172A'|escape};">
                                                    <svg class="vmr-icon " width="24" height="24" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l-3 2"/></svg>
                                                </div>
                                                <span class="log-action-title">{$log.action|escape}</span>
                                            </div>
                                        </td>
                                        <td><span class="log-desc-text">{$log.description|escape|default:'-'}</span></td>
                                        <td>
                                            <span class="ip-badge-neutral"><svg class="vmr-icon text-secondary" width="24" height="24" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="5" y="3" width="14" height="13" rx="1"/><path d="M5 16 2 21h20l-3-5"/></svg> {$log.ip|escape}</span>
                                        </td>
                                        <td><span class="text-secondary font-monospace small">{$log.date|escape}</span></td>
                                        <td>
                                            {if $log.status eq 'danger'}
                                                <span class="badge-status-danger"><svg class="vmr-icon " width="24" height="24" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"/><path d="m9 9 6 6m0-6-6 6"/></svg> {$log.status_label|default:'Failed'|escape}</span>
                                            {elseif $log.status eq 'warning'}
                                                <span class="badge-status-warning"><svg class="vmr-icon " width="24" height="24" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg> {$log.status_label|default:'Pending'|escape}</span>
                                            {else}
                                                <span class="badge-status-success"><svg class="vmr-icon " width="24" height="24" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/></svg> {$log.status_label|default:'Success'|escape}</span>
                                            {/if}
                                        </td>
                                    </tr>
                                {/foreach}
                            {else}
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-secondary">
                                        <svg width="32" height="32" class="vmr-icon d-block mx-auto mb-2 text-muted" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l-3 2"/></svg>
                                        {$LANG.vmr_no_activity_found|escape}
                                    </td>
                                </tr>
                            {/if}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- TAB 4: YÖNETİM & YENİDEN KUR (SETTINGS) -->
        <div id="vmr-tab-settings" class="vmr-tab-content" style="display:none;">
            <div class="row g-4">
                <!-- Root Şifre Değiştir -->
                <div class="col-md-6">
                    <div class="info-card" style="padding:24px;height:100%;">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false" class="vmr-icon " style="color:var(--gold);" width="24" height="24"><g fill="currentColor"><path d="M2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2C16.714 2 19.0711 2 20.5355 3.46447C22 4.92893 22 7.28595 22 12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12Z" opacity=".5"></path><path fill-rule="evenodd" d="M11.663 11.25C11.3245 9.81665 10.0368 8.75 8.5 8.75C6.70507 8.75 5.25 10.2051 5.25 12C5.25 13.7949 6.70507 15.25 8.5 15.25C10.0368 15.25 11.3245 14.1834 11.663 12.75H14.75V13.5C14.75 13.9142 15.0858 14.25 15.5 14.25C15.9142 14.25 16.25 13.9142 16.25 13.5V12.75H17C17.1381 12.75 17.25 12.8619 17.25 13V14C17.25 14.4142 17.5858 14.75 18 14.75C18.4142 14.75 18.75 14.4142 18.75 14V13C18.75 12.0335 17.9665 11.25 17 11.25H11.663ZM8.5 10.25C7.5335 10.25 6.75 11.0335 6.75 12C6.75 12.9665 7.5335 13.75 8.5 13.75C9.4665 13.75 10.25 12.9665 10.25 12C10.25 11.0335 9.4665 10.25 8.5 10.25Z" clip-rule="evenodd"></path></g></svg>
                            <h5 class="fw-bold text-dark m-0" style="font-size:16.8px;">{$LANG.vmr_change_pass_title|escape}</h5>
                        </div>
                        <p class="text-secondary small mb-3">{$LANG.vmr_change_pass_desc|escape}</p>
                        <form method="post" data-vmr-confirm="{$LANG.vmr_confirm_change_pass|escape}">
                            <input type="hidden" name="token" value="{$csrfToken|escape}">
                            <input type="hidden" name="vmrobot_action" value="change_password">
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-secondary">{$LANG.vmr_new_password|escape}</label>
                                <input type="password" name="vmr_new_password" id="vmr_new_password" placeholder="{$LANG.vmr_new_pass_placeholder|escape}" minlength="8" maxlength="64" required class="form-control-custom">
                            </div>
                            <button type="submit" class="btn-action-primary"><svg class="vmr-icon " width="24" height="24" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 3 3 7v6c0 5 9 9 9 9s9-4 9-9V7zM8 12l3 3 5-6"/></svg> {$LANG.vmr_btn_update_pass|escape}</button>
                        </form>
                    </div>
                </div>

                <!-- İşletim Sistemi Yeniden Kur (Format) -->
                <div class="col-md-6">
                    <div class="info-card border-danger-subtle" style="padding:24px;height:100%;">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false" class="vmr-icon " style="color:#dc3545;" width="24" height="24"><g fill="currentColor"><path d="M12 3C9.68925 3 8.23007 5.58716 5.31171 10.7615L4.94805 11.4063C2.52291 15.7061 1.31034 17.856 2.40626 19.428C3.50217 21 6.21356 21 11.6363 21H12.3637C17.7864 21 20.4978 21 21.5937 19.428C22.6897 17.856 21.4771 15.7061 19.0519 11.4063L18.6883 10.7615C15.7699 5.58716 14.3107 3 12 3Z" opacity=".5"></path><path d="M12 7.25C12.4142 7.25 12.75 7.58579 12.75 8V13C12.75 13.4142 12.4142 13.75 12 13.75C11.5858 13.75 11.25 13.4142 11.25 13V8C11.25 7.58579 11.5858 7.25 12 7.25Z"></path><path d="M12 17C12.5523 17 13 16.5523 13 16C13 15.4477 12.5523 15 12 15C11.4477 15 11 15.4477 11 16C11 16.5523 11.4477 17 12 17Z"></path></g></svg>
                            <h5 class="fw-bold text-danger m-0" style="font-size:16.8px;">{$LANG.vmr_reinstall_title|escape}</h5>
                        </div>
                        <p class="text-danger small mb-3"><strong>{$LANG.vmr_reinstall_warning|escape}</strong></p>
                        <form method="post" data-vmr-confirm="{$LANG.vmr_confirm_reinstall|escape}">
                            <input type="hidden" name="token" value="{$csrfToken|escape}">
                            <input type="hidden" name="vmrobot_action" value="reinstall">

                            <div class="mb-3">
                                <label class="form-label small fw-bold text-secondary">{$LANG.vmr_new_template|escape}</label>
                                <select name="vmr_template" id="vmr_reinstall_template_select" class="form-control-custom">
                                    {if $templates}
                                        {foreach from=$templates item=tpl}
                                            <option value="{$tpl.id|escape}">{$tpl.name|escape}</option>
                                        {/foreach}
                                    {else}
                                        <option value="">İşletim sistemleri yükleniyor...</option>
                                    {/if}
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold text-secondary">{$LANG.vmr_new_pass_opt|escape}</label>
                                <input type="password" name="vmr_reinstall_password" id="vmr_reinstall_password" placeholder="{$LANG.vmr_new_pass_opt_placeholder|escape}" minlength="8" maxlength="64" class="form-control-custom">
                            </div>

                            <button type="submit" class="btn-action-danger"><svg class="vmr-icon " width="24" height="24" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 7v5h-5M4 17v-5h5M20 12a8 8 0 0 0-14-5m-2 5a8 8 0 0 0 14 5"/></svg> {$LANG.vmr_btn_reinstall|escape}</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

</div>

{* CSS & STYLING TOKENS (GILROY + NETIYO SPEC) *}
{literal}
<style id="vmr-wisecp-shared-design">
:where(#vmr-management-panel,#vmr-setup-screen){
    --vmr-primary: #0F172A;
    --vmr-secondary: #64748B;
    --vmr-accent: #ff7700;
    --vmr-gold: #C8A165;
    --vmr-border: #E2E8F0;
    --vmr-surface: #FFFFFF;
    --vmr-surface-card: #FFFFFF;
    --vmr-bg-subtle: #F8FAFC;
    --vmr-bg-subtle-hover: #F1F5F9;
    --vmr-success: #10B981;
    --vmr-danger: #EF4444;
    --vmr-warning: #F59E0B;
    --vmr-info: #3B82F6;
    --vmr-ring-track: #E2E8F0;
    --vmr-ring-cpu: #0F172A;
    --vmr-shadow-soft: 0 4px 6px -1px rgba(0, 0, 0, 0.03), 0 2px 4px -1px rgba(0, 0, 0, 0.02);
    --vmr-shadow-float: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 10px 10px -5px rgba(0, 0, 0, 0.02);
}
:root[data-bs-theme="dark"] :where(#vmr-management-panel,#vmr-setup-screen),html[data-bs-theme="dark"] :where(#vmr-management-panel,#vmr-setup-screen),body[data-bs-theme="dark"] :where(#vmr-management-panel,#vmr-setup-screen),[data-theme="dark"] :where(#vmr-management-panel,#vmr-setup-screen), :where(#vmr-management-panel,#vmr-setup-screen)[data-theme="dark"],.theme-dark :where(#vmr-management-panel,#vmr-setup-screen), :where(#vmr-management-panel,#vmr-setup-screen).theme-dark,.dark :where(#vmr-management-panel,#vmr-setup-screen), :where(#vmr-management-panel,#vmr-setup-screen).dark,.dark-mode :where(#vmr-management-panel,#vmr-setup-screen), :where(#vmr-management-panel,#vmr-setup-screen).dark-mode,.vmr-dark :where(#vmr-management-panel,#vmr-setup-screen), :where(#vmr-management-panel,#vmr-setup-screen).vmr-dark,#vmr-management-panel.vmr-dark{
    --vmr-primary: #F8FAFC;
    --vmr-secondary: #94A3B8;
    --vmr-accent: #ff7700;
    --vmr-gold: #E5B869;
    --vmr-border: #222C38;
    --vmr-surface: #121A24;
    --vmr-surface-card: #15202C;
    --vmr-bg-subtle: #182330;
    --vmr-bg-subtle-hover: #202D3D;
    --vmr-success: #10B981;
    --vmr-danger: #EF4444;
    --vmr-warning: #F59E0B;
    --vmr-info: #38BDF8;
    --vmr-ring-track: #222C38;
    --vmr-ring-cpu: #ff7700;
    --vmr-shadow-soft: 0 4px 16px rgba(0, 0, 0, 0.35);
    --vmr-shadow-float: 0 16px 32px rgba(0, 0, 0, 0.55);
}
:where(#vmr-management-panel,#vmr-setup-screen) .spin{
    display: inline-block;
    animation: vmrSpin 0.9s linear infinite;
}
@keyframes vmrSpin{
    100% { transform: rotate(360deg); }
}
#vmr-management-panel{
    font-family: 'Gilroy', 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif !important;
    color: #334155;
    font-weight: 400;
    padding: 10px 0;
    max-width: 100%;
    margin: 0 auto;
}
:where(#vmr-management-panel,#vmr-setup-screen) .alert-box{
    padding: 14px 18px;
    border-radius: 12px;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 14.72px;
    font-weight: 500;
}
:where(#vmr-management-panel,#vmr-setup-screen) .alert-box.success{
    background: #ECFDF5;
    color: #065F46;
    border: 1px solid #A7F3D0;
}
:where(#vmr-management-panel,#vmr-setup-screen) .alert-box.error{
    background: #FEF2F2;
    color: #991B1B;
    border: 1px solid #FECACA;
}
:where(#vmr-management-panel,#vmr-setup-screen) .alert-box.warning{
    background: #FFFBEB;
    color: #92400E;
    border: 1px solid #FDE68A;
}
:where(#vmr-management-panel,#vmr-setup-screen) .ny-header{
    background: var(--vmr-surface);
    border: 1px solid var(--vmr-border);
    border-radius: 16px;
    padding: 24px 28px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: var(--vmr-shadow-soft);
    margin-bottom: 20px;
    flex-wrap: wrap;
    gap: 20px;
}
:where(#vmr-management-panel,#vmr-setup-screen) .server-title{
    font-size: 23.2px;
    font-weight: 700;
    color: var(--vmr-primary);
    line-height: 1.2;
}
:where(#vmr-management-panel,#vmr-setup-screen) .status-dot-pulse{
    width: 10px;
    height: 10px;
    border-radius: 50%;
    display: inline-block;
}
:where(#vmr-management-panel,#vmr-setup-screen) .status-dot-pulse.green{
    background: #22C55E;
    box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7);
    animation: vmrPulseGreen 2s infinite;
}
:where(#vmr-management-panel,#vmr-setup-screen) .status-dot-pulse.red{
    background: #EF4444;
    box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7);
    animation: vmrPulseRed 2s infinite;
}
:where(#vmr-management-panel,#vmr-setup-screen) .status-dot-pulse.amber{
    background: #F59E0B;
    box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.7);
    animation: vmrPulseAmber 2s infinite;
}
@keyframes vmrPulseGreen{
    0% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7); transform: scale(1); }
    50% { box-shadow: 0 0 0 7px rgba(34, 197, 94, 0); transform: scale(1.1); }
    100% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0); transform: scale(1); }
}
@keyframes vmrPulseRed{
    0% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7); transform: scale(1); }
    50% { box-shadow: 0 0 0 7px rgba(239, 68, 68, 0); transform: scale(1.1); }
    100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); transform: scale(1); }
}
@keyframes vmrPulseAmber{
    0% { box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.7); transform: scale(1); }
    50% { box-shadow: 0 0 0 7px rgba(245, 158, 11, 0); transform: scale(1.1); }
    100% { box-shadow: 0 0 0 0 rgba(245, 158, 11, 0); transform: scale(1); }
}
:where(#vmr-management-panel,#vmr-setup-screen) .node-badge{
    background: var(--vmr-bg-subtle);
    color: var(--vmr-secondary);
    padding: 5px 12px;
    border-radius: 8px;
    font-size: 12.8px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    border: 1px solid var(--vmr-border);
}
:where(#vmr-management-panel,#vmr-setup-screen) .ip-pill{
    background: var(--vmr-bg-subtle);
    color: var(--vmr-primary);
    padding: 5px 12px;
    border-radius: 8px;
    font-size: 13.12px;
    font-family: monospace;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    border: 1px solid var(--vmr-border);
    transition: all 0.2s;
}
:where(#vmr-management-panel,#vmr-setup-screen) .ip-pill:hover{
    background: var(--vmr-bg-subtle-hover);
    border-color: var(--vmr-accent);
    color: var(--vmr-accent);
}
:where(#vmr-management-panel,#vmr-setup-screen) .controls-container{
    display: flex;
    align-items: center;
    gap: 12px;
}
:where(#vmr-management-panel,#vmr-setup-screen) .control-group-vibrant{
    display: inline-flex;
    background: var(--vmr-bg-subtle);
    padding: 4px;
    border-radius: 12px;
    border: 1px solid var(--vmr-border);
    gap: 4px;
}
:where(#vmr-management-panel,#vmr-setup-screen) .btn-ctrl-vibrant{
    width: 38px;
    height: 38px;
    border-radius: 8px;
    border: none;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    cursor: pointer;
    transition: all 0.2s;
    background: transparent;
}
:where(#vmr-management-panel,#vmr-setup-screen) .btn-ctrl-vibrant.start{ color: #10B981; }
:where(#vmr-management-panel,#vmr-setup-screen) .btn-ctrl-vibrant.start:hover{ background: rgba(16, 185, 129, 0.15); transform: scale(1.05); }
:where(#vmr-management-panel,#vmr-setup-screen) .btn-ctrl-vibrant.restart{ color: #F59E0B; }
:where(#vmr-management-panel,#vmr-setup-screen) .btn-ctrl-vibrant.restart:hover{ background: rgba(245, 158, 11, 0.15); transform: scale(1.05); }
:where(#vmr-management-panel,#vmr-setup-screen) .btn-ctrl-vibrant.shutdown{ color: var(--vmr-secondary); }
:where(#vmr-management-panel,#vmr-setup-screen) .btn-ctrl-vibrant.shutdown:hover{ background: var(--vmr-bg-subtle-hover); color: var(--vmr-primary); transform: scale(1.05); }
:where(#vmr-management-panel,#vmr-setup-screen) .btn-ctrl-vibrant.stop{ color: #EF4444; }
:where(#vmr-management-panel,#vmr-setup-screen) .btn-ctrl-vibrant.stop:hover{ background: rgba(239, 68, 68, 0.15); transform: scale(1.05); }
:where(#vmr-management-panel,#vmr-setup-screen) .btn-ctrl-vibrant:disabled{ opacity: 0.4; cursor: not-allowed; transform: none; }
:where(#vmr-management-panel,#vmr-setup-screen) .divider-v{
    width: 1px;
    height: 32px;
    background: var(--vmr-border);
}
:where(#vmr-management-panel,#vmr-setup-screen) .btn-vnc{
    background: #0F172A;
    color: #FFFFFF !important;
    border: 1px solid transparent;
    padding: 8px 18px;
    border-radius: 10px;
    font-size: 13.6px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    transition: all 0.2s;
}
:where(#vmr-management-panel,#vmr-setup-screen) .btn-vnc:hover{
    background: #ff7700;
    border-color: #ff7700;
    color: #FFFFFF !important;
    transform: translateY(-1px);
}
:where(#vmr-management-panel,#vmr-setup-screen) .ny-nav{
    display: flex;
    gap: 8px;
    border-bottom: 2px solid var(--vmr-border);
    margin-bottom: 24px;
    overflow-x: auto;
    padding-bottom: 2px;
}
:where(#vmr-management-panel,#vmr-setup-screen) .nav-link-c{
    padding: 10px 18px;
    font-size: 14.08px;
    font-weight: 600;
    color: var(--vmr-secondary);
    border-radius: 10px 10px 0 0;
    text-decoration: none !important;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.2s;
    border-bottom: 2px solid transparent;
    margin-bottom: -2px;
    white-space: nowrap;
}
:where(#vmr-management-panel,#vmr-setup-screen) .nav-link-c:hover{
    color: var(--vmr-primary);
    background: #F8FAFC;
}
:where(#vmr-management-panel,#vmr-setup-screen) .nav-link-c.active{
    color: var(--vmr-accent);
    border-bottom-color: var(--vmr-accent);
    background: transparent;
}
:where(#vmr-management-panel,#vmr-setup-screen) .metric-card-fixed{
    background: var(--vmr-surface);
    border: 1px solid var(--vmr-border);
    border-radius: 16px;
    padding: 16px;
    box-shadow: var(--vmr-shadow-soft);
    display: flex;
    align-items: center;
    gap: 14px;
    height: 100%;
}
:where(#vmr-management-panel,#vmr-setup-screen) .ring-container-sm{
    position: relative;
    width: 52px;
    height: 52px;
    flex-shrink: 0;
}
:where(#vmr-management-panel,#vmr-setup-screen) .ring-fill{
    width: 100%;
    height: 100%;
    border-radius: 50%;
}
:where(#vmr-management-panel,#vmr-setup-screen) .ring-hole-sm{
    position: absolute;
    top: 5px;
    left: 5px;
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background: var(--vmr-surface);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 10.4px;
    font-weight: 700;
    color: var(--vmr-primary);
}
:where(#vmr-management-panel,#vmr-setup-screen) .metric-info-fixed h6{
    margin: 0;
    font-size: 11.52px;
    font-weight: 700;
    color: var(--vmr-secondary);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
:where(#vmr-management-panel,#vmr-setup-screen) .metric-info-fixed h3{
    margin: 4px 0 0 0;
    font-size: 20px;
    font-weight: 800;
    color: var(--vmr-primary);
}
:where(#vmr-management-panel,#vmr-setup-screen) .metric-info-fixed h3 span,:where(#vmr-management-panel,#vmr-setup-screen) .metric-info-fixed h3 small{
    font-size: 12px;
    font-weight: 500;
    color: var(--vmr-secondary);
}
:where(#vmr-management-panel,#vmr-setup-screen) .spark-container-live{
    display: flex;
    align-items: flex-end;
    gap: 4px;
    height: 24px;
    width: 60px;
}
:where(#vmr-management-panel,#vmr-setup-screen) .spark-bar{
    width: 8px;
    background: #10B981;
    border-radius: 2px;
    transition: height 0.6s ease;
}
:where(#vmr-management-panel,#vmr-setup-screen) .info-card{
    background: var(--vmr-surface);
    border: 1px solid var(--vmr-border);
    border-radius: 16px;
    box-shadow: var(--vmr-shadow-soft);
    overflow: hidden;
}
:where(#vmr-management-panel,#vmr-setup-screen) .info-header{
    padding: 16px 20px;
    border-bottom: 1px solid var(--vmr-border);
    display: flex;
    justify-content: space-between;
    align-items: center;
}
:where(#vmr-management-panel,#vmr-setup-screen) .info-body{
    padding: 18px 20px;
}
:where(#vmr-management-panel,#vmr-setup-screen) .info-row{
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 9px 0;
    font-size: 13.6px;
    border-bottom: 1px dashed var(--vmr-border);
}
:where(#vmr-management-panel,#vmr-setup-screen) .info-row:last-child{
    border-bottom: none;
}
:where(#vmr-management-panel,#vmr-setup-screen) .info-row .lbl{
    color: var(--vmr-secondary);
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}
:where(#vmr-management-panel,#vmr-setup-screen) .info-row .val{
    color: var(--vmr-primary);
    font-weight: 600;
}
:where(#vmr-management-panel,#vmr-setup-screen) .info-row .val.val-green{
    color: #10B981;
}
:where(#vmr-management-panel,#vmr-setup-screen) .border-end-custom{
    border-right: 1px solid var(--vmr-border);
    padding-right: 20px;
}
@media (max-width: 767px){:where(#vmr-management-panel,#vmr-setup-screen) .border-end-custom{
        border-right: none;
        padding-right: 0;
        margin-bottom: 14px;
        padding-bottom: 14px;
        border-bottom: 1px solid var(--vmr-border);
    }}
:where(#vmr-management-panel,#vmr-setup-screen) .os-logo-badge{
    display: inline-flex;
    align-items: center;
    background: var(--vmr-bg-subtle);
    border: 1px solid var(--vmr-border);
    border-radius: 6px;
    padding: 2px 6px;
}
:where(#vmr-management-panel,#vmr-setup-screen) .os-logo-img{
    height: 18px;
    width: auto;
    object-fit: contain;
}
:where(#vmr-management-panel,#vmr-setup-screen) .service-card-pro{
    background: var(--vmr-surface);
    border: 1px solid var(--vmr-border);
    border-radius: 16px;
    overflow: hidden;
    box-shadow: var(--vmr-shadow-soft);
    margin-bottom: 20px;
    position: relative;
}
:where(#vmr-management-panel,#vmr-setup-screen) .bg-icon{
    position: absolute;
    top: 10px;
    right: -15px;
    font-size: 120px;
    color: var(--vmr-primary);
    opacity: 0.03;
    transform: rotate(15deg);
    pointer-events: none;
}
:where(#vmr-management-panel,#vmr-setup-screen) .svc-pro-body{
    padding: 24px 22px;
}
:where(#vmr-management-panel,#vmr-setup-screen) .time-big{
    font-size: 35.2px;
    font-weight: 700;
    color: var(--vmr-primary);
    line-height: 1;
}
:where(#vmr-management-panel,#vmr-setup-screen) .time-label{
    font-size: 12px;
    font-weight: 700;
    color: var(--vmr-secondary);
    text-transform: uppercase;
}
:where(#vmr-management-panel,#vmr-setup-screen) .pro-progress{
    height: 7px;
    background: var(--vmr-bg-subtle);
    border-radius: 10px;
    margin: 18px auto 14px auto;
    overflow: hidden;
}
:where(#vmr-management-panel,#vmr-setup-screen) .pro-fill{
    height: 100%;
    background: var(--vmr-success);
    border-radius: 10px;
}
:where(#vmr-management-panel,#vmr-setup-screen) .svc-pro-footer{
    background: var(--vmr-bg-subtle);
    border-top: 1px solid var(--vmr-border);
    padding: 14px 22px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
:where(#vmr-management-panel,#vmr-setup-screen) .price-tag{
    font-size: 20.8px;
    font-weight: 700;
    color: var(--vmr-primary);
}
:where(#vmr-management-panel,#vmr-setup-screen) .btn-renew-pro{
    background: var(--vmr-primary);
    color: var(--vmr-surface) !important;
    padding: 8px 18px;
    border-radius: 8px;
    font-weight: 600;
    border: 1px solid var(--vmr-border);
    font-size: 13.6px;
    transition: 0.2s;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    text-decoration: none;
    cursor: pointer;
}
:where(#vmr-management-panel,#vmr-setup-screen) .btn-renew-pro:hover{
    background: var(--vmr-gold);
    color: #fff !important;
    transform: translateY(-1px);
}
:where(#vmr-management-panel,#vmr-setup-screen) .action-item{
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 14px 18px;
    border-radius: 12px;
    background: var(--vmr-surface);
    border: 1px solid var(--vmr-border);
    margin-bottom: 10px;
    cursor: pointer;
    transition: 0.2s;
}
:where(#vmr-management-panel,#vmr-setup-screen) .action-item:hover{
    border-color: var(--vmr-accent);
    background: var(--vmr-bg-subtle-hover);
    box-shadow: var(--vmr-shadow-soft);
    transform: translateY(-1px);
}
:where(#vmr-management-panel,#vmr-setup-screen) .svc-dates-container{
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 14px;
    margin-top: 16px;
    padding: 10px 14px;
    background: var(--vmr-bg-subtle);
    border: 1px solid var(--vmr-border);
    border-radius: 10px;
}
:where(#vmr-management-panel,#vmr-setup-screen) .svc-date-box{
    text-align: center;
    flex: 1;
    min-width: 0;
}
:where(#vmr-management-panel,#vmr-setup-screen) .svc-date-lbl{
    font-size: 11.52px;
    color: var(--vmr-secondary);
    text-transform: uppercase;
    font-weight: 600;
    display: block;
    margin-bottom: 2px;
    letter-spacing: 0.4px;
}
:where(#vmr-management-panel,#vmr-setup-screen) .svc-date-val{
    color: var(--vmr-primary);
    font-size: 13.12px;
    font-weight: 700;
    white-space: nowrap;
    display: block;
}
:where(#vmr-management-panel,#vmr-setup-screen) .svc-date-divider{
    width: 1px;
    height: 24px;
    background: var(--vmr-border);
    flex-shrink: 0;
}
:where(#vmr-management-panel,#vmr-setup-screen) .vmr-sub-box{
    background: var(--vmr-bg-subtle);
    border: 1px solid var(--vmr-border);
    border-radius: 12px;
    padding: 20px;
}
:where(#vmr-management-panel,#vmr-setup-screen) .vmr-text-title{
    color: var(--vmr-primary) !important;
}
:where(#vmr-management-panel,#vmr-setup-screen) .vmr-badge-subtle{
    background: var(--vmr-bg-subtle) !important;
    color: var(--vmr-primary) !important;
    border: 1px solid var(--vmr-border) !important;
    font-weight: 600;
}
:where(#vmr-management-panel,#vmr-setup-screen) .badge-active-svc{
    background: rgba(16, 185, 129, 0.12) !important;
    color: #10B981 !important;
    border: 1px solid rgba(16, 185, 129, 0.28) !important;
    font-weight: 600;
    border-radius: 6px;
}
:where(#vmr-management-panel,#vmr-setup-screen) .vmr-input-readonly{
    background: var(--vmr-bg-subtle) !important;
    color: var(--vmr-secondary) !important;
    border-color: var(--vmr-border) !important;
    cursor: not-allowed;
}
:where(#vmr-management-panel,#vmr-setup-screen) .form-control-custom{
    width: 100%;
    padding: 10px 14px;
    border: 1px solid var(--vmr-border);
    border-radius: 8px;
    font-family: inherit;
    font-size: 14.08px;
    color: var(--vmr-primary);
    box-sizing: border-box;
    background: var(--vmr-bg-subtle);
    transition: 0.2s;
}
:where(#vmr-management-panel,#vmr-setup-screen) .form-control-custom:focus{
    outline: none;
    border-color: var(--vmr-accent);
    background: var(--vmr-surface);
    box-shadow: 0 0 0 1px var(--vmr-accent);
    color: var(--vmr-primary);
}
:where(#vmr-management-panel,#vmr-setup-screen) .btn-action-primary{
    background: var(--vmr-primary);
    color: var(--vmr-surface);
    border: 1px solid var(--vmr-border);
    padding: 10px 20px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 14.08px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: 0.2s;
}
:where(#vmr-management-panel,#vmr-setup-screen) .btn-action-primary:hover{
    background: var(--vmr-gold);
    color: #fff;
    border-color: var(--vmr-gold);
}
:where(#vmr-management-panel,#vmr-setup-screen) .btn-action-danger{
    background: #DC2626;
    color: #fff;
    border: none;
    padding: 10px 20px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 14.08px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: 0.2s;
}
:where(#vmr-management-panel,#vmr-setup-screen) .btn-action-danger:hover{
    background: #B91C1C;
}
:where(#vmr-management-panel,#vmr-setup-screen) .btn-credential-action{
    background: transparent;
    border: none;
    color: var(--vmr-secondary);
    cursor: pointer;
    padding: 2px 6px;
    border-radius: 4px;
    transition: all 0.2s;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 17.6px;
}
:where(#vmr-management-panel,#vmr-setup-screen) .btn-credential-action:hover{
    color: var(--vmr-primary);
    background: var(--vmr-bg-subtle);
}
:where(#vmr-management-panel,#vmr-setup-screen) .password-mask{
    font-family: monospace;
    letter-spacing: 2px;
    font-size: 15.2px;
}
:where(#vmr-management-panel,#vmr-setup-screen) .graph-toolbar{
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 18px;
}
:where(#vmr-management-panel,#vmr-setup-screen) .filter-group{
    display: inline-flex;
    background: var(--vmr-bg-subtle);
    padding: 4px;
    border-radius: 10px;
    border: 1px solid var(--vmr-border);
    box-shadow: var(--vmr-shadow-soft);
}
:where(#vmr-management-panel,#vmr-setup-screen) .filter-btn{
    border: none;
    background: transparent;
    padding: 6px 16px;
    border-radius: 8px;
    color: var(--vmr-secondary);
    font-size: 13.12px;
    font-weight: 600;
    transition: 0.2s;
    cursor: pointer;
}
:where(#vmr-management-panel,#vmr-setup-screen) .filter-btn:hover{
    color: var(--vmr-primary);
    background: var(--vmr-bg-subtle-hover);
}
:where(#vmr-management-panel,#vmr-setup-screen) .filter-btn.active{
    background: var(--vmr-primary);
    color: var(--vmr-surface);
}
:where(#vmr-management-panel,#vmr-setup-screen) .refresh-btn{
    width: 38px;
    height: 38px;
    border-radius: 10px;
    border: 1px solid var(--vmr-border);
    background: var(--vmr-bg-subtle);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--vmr-secondary);
    cursor: pointer;
    transition: 0.2s;
    box-shadow: var(--vmr-shadow-soft);
}
:where(#vmr-management-panel,#vmr-setup-screen) .refresh-btn:hover{
    background: var(--vmr-bg-subtle-hover);
    color: var(--vmr-primary);
}
:where(#vmr-management-panel,#vmr-setup-screen) .charts-container{
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px;
}
@media (max-width: 991px){:where(#vmr-management-panel,#vmr-setup-screen) .charts-container{ grid-template-columns: 1fr; }}
:where(#vmr-management-panel,#vmr-setup-screen) .chart-card{
    background: var(--vmr-surface);
    border-radius: 16px;
    border: 1px solid var(--vmr-border);
    padding: 18px 20px;
    box-shadow: var(--vmr-shadow-soft);
    display: flex;
    flex-direction: column;
    min-height: 260px;
}
:where(#vmr-management-panel,#vmr-setup-screen) .chart-header{
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 12px;
}
:where(#vmr-management-panel,#vmr-setup-screen) .chart-title{
    font-size: 15.2px;
    font-weight: 600;
    color: var(--vmr-primary);
    display: flex;
    align-items: center;
    gap: 8px;
}
:where(#vmr-management-panel,#vmr-setup-screen) .chart-badge{
    font-size: 12px;
    padding: 3px 8px;
    border-radius: 6px;
    background: var(--vmr-bg-subtle);
    color: var(--vmr-secondary);
    font-weight: 600;
    border: 1px solid var(--vmr-border);
}
:where(#vmr-management-panel,#vmr-setup-screen) .chart-body{
    flex-grow: 1;
    position: relative;
    width: 100%;
    min-height: 180px;
}
:where(#vmr-management-panel,#vmr-setup-screen) .table-custom{
    width: 100%;
    margin-bottom: 0;
}
:where(#vmr-management-panel,#vmr-setup-screen) .table-custom th{
    font-size: 12.48px;
    font-weight: 700;
    text-transform: uppercase;
    color: var(--vmr-secondary);
    border-bottom: 1px solid var(--vmr-border);
    padding: 12px 14px;
}
:where(#vmr-management-panel,#vmr-setup-screen) .table-custom td{
    padding: 14px;
    font-size: 14.08px;
    vertical-align: middle;
    border-bottom: 1px solid var(--vmr-border);
    color: var(--vmr-primary);
}
:where(#vmr-management-panel,#vmr-setup-screen) .table-custom tbody tr:hover td{
    background: var(--vmr-bg-subtle);
}
:where(#vmr-management-panel,#vmr-setup-screen) .snap-icon-box{
    width: 32px;
    height: 32px;
    border-radius: 8px;
    background: var(--vmr-bg-subtle);
    color: var(--vmr-primary);
    border: 1px solid var(--vmr-border);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    flex-shrink: 0;
}
:where(#vmr-management-panel,#vmr-setup-screen) .badge-snap-ram{
    background: rgba(79, 70, 229, 0.12);
    color: #818cf8;
    border: 1px solid rgba(129, 140, 248, 0.3);
    padding: 3px 8px;
    border-radius: 6px;
    font-size: 12.48px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}
:where(#vmr-management-panel,#vmr-setup-screen) .badge-snap-disk{
    background: var(--vmr-bg-subtle);
    color: var(--vmr-secondary);
    border: 1px solid var(--vmr-border);
    padding: 3px 8px;
    border-radius: 6px;
    font-size: 12.48px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}
:where(#vmr-management-panel,#vmr-setup-screen) .btn-snap-rollback{
    background: var(--vmr-bg-subtle);
    border: 1px solid var(--vmr-border);
    color: var(--vmr-primary);
    padding: 5px 12px;
    border-radius: 6px;
    font-size: 12.8px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.2s;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}
:where(#vmr-management-panel,#vmr-setup-screen) .btn-snap-rollback:hover{
    background: var(--vmr-bg-subtle-hover);
    border-color: var(--vmr-accent);
    color: var(--vmr-accent);
}
:where(#vmr-management-panel,#vmr-setup-screen) .btn-snap-delete{
    background: #FEF2F2;
    border: 1px solid #FECACA;
    color: #DC2626;
    padding: 5px 8px;
    border-radius: 6px;
    font-size: 13.6px;
    cursor: pointer;
    transition: 0.2s;
}
:where(#vmr-management-panel,#vmr-setup-screen) .btn-snap-delete:hover{
    background: #DC2626;
    color: #fff;
}
:where(#vmr-management-panel,#vmr-setup-screen) .badge-status-success{
    background: #ECFDF5;
    color: #065F46;
    border: 1px solid #A7F3D0;
    padding: 4px 10px;
    border-radius: 6px;
    font-size: 12.48px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}
:where(#vmr-management-panel,#vmr-setup-screen) .badge-status-danger{
    background: #FEF2F2;
    color: #991B1B;
    border: 1px solid #FECACA;
    padding: 4px 10px;
    border-radius: 6px;
    font-size: 12.48px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}
:where(#vmr-management-panel,#vmr-setup-screen) .badge-status-warning{
    background: #FFFBEB;
    color: #92400E;
    border: 1px solid #FDE68A;
    padding: 4px 10px;
    border-radius: 6px;
    font-size: 12.48px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}
:where(#vmr-management-panel,#vmr-setup-screen) .vmr-stepper-dark{
    background: #000000;
    background-image: radial-gradient(#1c1c1e 1px, transparent 1px);
    background-size: 28px 28px;
    color: #ffffff;
    padding: 65px 25px;
    border-radius: 16px;
    font-family: 'Gilroy', 'Plus Jakarta Sans', -apple-system, sans-serif;
    text-align: center;
    box-shadow: 0 12px 48px rgba(0,0,0,0.9);
    margin: 15px 0;
}
:where(#vmr-management-panel,#vmr-setup-screen) .vmr-stepper-dark h1{
    font-size: 40px;
    font-weight: 500;
    letter-spacing: -0.5px;
    margin: 0 0 10px 0;
    color: #ffffff;
}
:where(#vmr-management-panel,#vmr-setup-screen) .vmr-stepper-dark p{
    font-size: 15px;
    color: #8a8a93;
    margin: 0 0 45px 0;
    font-weight: 300;
}
:where(#vmr-management-panel,#vmr-setup-screen) .vmr-step-list{
    max-width: 480px;
    margin: 0 auto;
    text-align: left;
}
:where(#vmr-management-panel,#vmr-setup-screen) .vmr-step-row{
    display: flex;
    align-items: center;
    margin-bottom: 22px;
    transition: all 0.3s ease;
}
:where(#vmr-management-panel,#vmr-setup-screen) .vmr-step-icon{
    width: 28px;
    height: 28px;
    margin-right: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    flex-shrink: 0;
}
:where(#vmr-management-panel,#vmr-setup-screen) .vmr-circle{
    width: 20px;
    height: 20px;
    border-radius: 50%;
    border: 2px solid #ff7700;
    box-sizing: border-box;
}
:where(#vmr-management-panel,#vmr-setup-screen) .vmr-spin-circle{
    width: 22px;
    height: 22px;
    border-radius: 50%;
    border: 2.5px solid rgba(255, 119, 0, 0.2);
    border-top-color: #ff7700;
    animation: vmrSpin 0.8s linear infinite;
    box-sizing: border-box;
}
:where(#vmr-management-panel,#vmr-setup-screen) .vmr-check-circle{
    width: 22px;
    height: 22px;
    border-radius: 50%;
    background: #ff7700;
    color: #000000;
    font-weight: 800;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
}
:where(#vmr-management-panel,#vmr-setup-screen) .vmr-step-title{
    font-size: 15px;
    color: #888888;
    font-weight: 400;
    letter-spacing: 0.2px;
}
:where(#vmr-management-panel,#vmr-setup-screen) .vmr-pulse-dot{
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #ff7700;
    margin-right: 10px;
    display: inline-block;
    animation: vmrPulseAmber 1.5s infinite;
}
:root[data-bs-theme="dark"] #vmr-management-panel,html[data-bs-theme="dark"] #vmr-management-panel,body[data-bs-theme="dark"] #vmr-management-panel,[data-theme="dark"] #vmr-management-panel,.theme-dark #vmr-management-panel,.dark #vmr-management-panel,.dark-mode #vmr-management-panel,.vmr-dark :where(#vmr-management-panel,#vmr-setup-screen), :where(#vmr-management-panel,#vmr-setup-screen).vmr-dark,#vmr-management-panel.vmr-dark{
    color: var(--vmr-primary) !important;
}
:root[data-bs-theme="dark"] #vmr-management-panel .text-dark,html[data-bs-theme="dark"] #vmr-management-panel .text-dark,body[data-bs-theme="dark"] #vmr-management-panel .text-dark,[data-theme="dark"] #vmr-management-panel .text-dark,:where(#vmr-management-panel,#vmr-setup-screen) .vmr-dark .text-dark{
    color: var(--vmr-primary) !important;
}
:root[data-bs-theme="dark"] #vmr-management-panel .bg-light,html[data-bs-theme="dark"] #vmr-management-panel .bg-light,body[data-bs-theme="dark"] #vmr-management-panel .bg-light,[data-theme="dark"] #vmr-management-panel .bg-light,:where(#vmr-management-panel,#vmr-setup-screen) .vmr-dark .bg-light{
    background-color: var(--vmr-bg-subtle) !important;
    color: var(--vmr-primary) !important;
    border-color: var(--vmr-border) !important;
}
:root[data-bs-theme="dark"] #vmr-management-panel .text-secondary,html[data-bs-theme="dark"] #vmr-management-panel .text-secondary,body[data-bs-theme="dark"] #vmr-management-panel .text-secondary,[data-theme="dark"] #vmr-management-panel .text-secondary,:where(#vmr-management-panel,#vmr-setup-screen) .vmr-dark .text-secondary{
    color: var(--vmr-secondary) !important;
}
:root[data-bs-theme="dark"] #vmr-management-panel .text-muted,html[data-bs-theme="dark"] #vmr-management-panel .text-muted,body[data-bs-theme="dark"] #vmr-management-panel .text-muted,[data-theme="dark"] #vmr-management-panel .text-muted,:where(#vmr-management-panel,#vmr-setup-screen) .vmr-dark .text-muted{
    color: var(--vmr-secondary) !important;
}
:root[data-bs-theme="dark"] #vmr-management-panel .border,html[data-bs-theme="dark"] #vmr-management-panel .border,body[data-bs-theme="dark"] #vmr-management-panel .border,[data-theme="dark"] #vmr-management-panel .border,:where(#vmr-management-panel,#vmr-setup-screen) .vmr-dark .border{
    border-color: var(--vmr-border) !important;
}
:root[data-bs-theme="dark"] #vmr-management-panel .list-group-item,html[data-bs-theme="dark"] #vmr-management-panel .list-group-item,body[data-bs-theme="dark"] #vmr-management-panel .list-group-item,[data-theme="dark"] #vmr-management-panel .list-group-item,:where(#vmr-management-panel,#vmr-setup-screen) .vmr-dark .list-group-item{
    color: var(--vmr-primary) !important;
    border-color: var(--vmr-border) !important;
    background: transparent !important;
}
:root[data-bs-theme="dark"] #vmr-management-panel .btn-vnc,html[data-bs-theme="dark"] #vmr-management-panel .btn-vnc,body[data-bs-theme="dark"] #vmr-management-panel .btn-vnc,[data-theme="dark"] #vmr-management-panel .btn-vnc,:where(#vmr-management-panel,#vmr-setup-screen) .vmr-dark .btn-vnc{
    background: #1E293B !important;
    border: 1px solid #334155 !important;
    color: #FFFFFF !important;
}
:root[data-bs-theme="dark"] #vmr-management-panel .btn-vnc:hover,html[data-bs-theme="dark"] #vmr-management-panel .btn-vnc:hover,body[data-bs-theme="dark"] #vmr-management-panel .btn-vnc:hover,[data-theme="dark"] #vmr-management-panel .btn-vnc:hover,:where(#vmr-management-panel,#vmr-setup-screen) .vmr-dark .btn-vnc:hover{
    background: #ff7700 !important;
    border-color: #ff7700 !important;
    color: #FFFFFF !important;
}
:root[data-bs-theme="dark"] #vmr-management-panel .action-item,html[data-bs-theme="dark"] #vmr-management-panel .action-item,body[data-bs-theme="dark"] #vmr-management-panel .action-item,[data-theme="dark"] #vmr-management-panel .action-item,:where(#vmr-management-panel,#vmr-setup-screen) .vmr-dark .action-item{
    background: var(--vmr-surface) !important;
    border-color: var(--vmr-border) !important;
}
:root[data-bs-theme="dark"] #vmr-management-panel .action-item:hover,html[data-bs-theme="dark"] #vmr-management-panel .action-item:hover,body[data-bs-theme="dark"] #vmr-management-panel .action-item:hover,[data-theme="dark"] #vmr-management-panel .action-item:hover,:where(#vmr-management-panel,#vmr-setup-screen) .vmr-dark .action-item:hover{
    background: var(--vmr-bg-subtle-hover) !important;
    border-color: var(--vmr-accent) !important;
}
:root[data-bs-theme="dark"] #vmr-management-panel .action-item .text-muted,html[data-bs-theme="dark"] #vmr-management-panel .action-item .text-muted,body[data-bs-theme="dark"] #vmr-management-panel .action-item .text-muted,[data-theme="dark"] #vmr-management-panel .action-item .text-muted,:where(#vmr-management-panel,#vmr-setup-screen) .vmr-dark .action-item .text-muted{
    color: var(--vmr-secondary) !important;
}
:where(#vmr-management-panel,#vmr-setup-screen) :root[data-bs-theme="dark"] .modal-content,:where(#vmr-management-panel,#vmr-setup-screen) html[data-bs-theme="dark"] .modal-content,:where(#vmr-management-panel,#vmr-setup-screen) body[data-bs-theme="dark"] .modal-content,:where(#vmr-management-panel,#vmr-setup-screen) [data-theme="dark"] .modal-content,:where(#vmr-management-panel,#vmr-setup-screen) .vmr-dark .modal-content{
    background-color: var(--vmr-surface) !important;
    border: 1px solid var(--vmr-border) !important;
    color: var(--vmr-primary) !important;
}
:where(#vmr-management-panel,#vmr-setup-screen) :root[data-bs-theme="dark"] .modal-header,:where(#vmr-management-panel,#vmr-setup-screen) :root[data-bs-theme="dark"] .modal-footer,:where(#vmr-management-panel,#vmr-setup-screen) html[data-bs-theme="dark"] .modal-header,:where(#vmr-management-panel,#vmr-setup-screen) html[data-bs-theme="dark"] .modal-footer,:where(#vmr-management-panel,#vmr-setup-screen) body[data-bs-theme="dark"] .modal-header,:where(#vmr-management-panel,#vmr-setup-screen) body[data-bs-theme="dark"] .modal-footer,:where(#vmr-management-panel,#vmr-setup-screen) [data-theme="dark"] .modal-header,:where(#vmr-management-panel,#vmr-setup-screen) [data-theme="dark"] .modal-footer,:where(#vmr-management-panel,#vmr-setup-screen) .vmr-dark .modal-header,:where(#vmr-management-panel,#vmr-setup-screen) .vmr-dark .modal-footer{
    border-color: var(--vmr-border) !important;
}
:where(#vmr-management-panel,#vmr-setup-screen) :root[data-bs-theme="dark"] .btn-close,:where(#vmr-management-panel,#vmr-setup-screen) html[data-bs-theme="dark"] .btn-close,:where(#vmr-management-panel,#vmr-setup-screen) body[data-bs-theme="dark"] .btn-close,:where(#vmr-management-panel,#vmr-setup-screen) .vmr-dark .btn-close{
    filter: invert(1) grayscale(100%) brightness(200%);
}
:where(#vmr-management-panel,#vmr-setup-screen) #vmr-tab-overview .vmr-overview-grid{display:grid;grid-template-columns:minmax(0,2fr) minmax(260px,1fr);gap:20px;align-items:start}
:where(#vmr-management-panel,#vmr-setup-screen) #vmr-tab-overview .vmr-overview-main,:where(#vmr-management-panel,#vmr-setup-screen) #vmr-tab-overview .vmr-overview-side{min-width:0;width:auto;max-width:none;padding:0}
:where(#vmr-management-panel,#vmr-setup-screen) #vmr-tab-overview .vmr-overview-metrics{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px;margin:0 0 20px}
:where(#vmr-management-panel,#vmr-setup-screen) #vmr-tab-overview .vmr-overview-metrics>div{width:auto;max-width:none;min-width:0;padding:0}
:where(#vmr-management-panel,#vmr-setup-screen) #vmr-tab-overview .metric-card-fixed{min-width:0;height:100%;box-sizing:border-box}
:where(#vmr-management-panel,#vmr-setup-screen) #vmr-tab-overview .metric-info-fixed{min-width:0}
:where(#vmr-management-panel,#vmr-setup-screen) #vmr-tab-overview .vmr-server-details-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}
:where(#vmr-management-panel,#vmr-setup-screen) #vmr-tab-overview .vmr-server-details-grid>div{width:auto;max-width:none;min-width:0;padding:0}
:where(#vmr-management-panel,#vmr-setup-screen) #vmr-tab-overview .info-row{gap:10px;flex-wrap:wrap}
:where(#vmr-management-panel,#vmr-setup-screen) #vmr-tab-overview .info-row .val{overflow-wrap:anywhere;min-width:0}
:where(#vmr-management-panel,#vmr-setup-screen) #vmr-tab-overview .info-row>.d-flex{min-width:0;max-width:100%;flex-wrap:wrap}
@media(max-width:1199px){:where(#vmr-management-panel,#vmr-setup-screen) #vmr-tab-overview .vmr-overview-metrics{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:991px){:where(#vmr-management-panel,#vmr-setup-screen) #vmr-tab-overview .vmr-overview-grid{grid-template-columns:minmax(0,1fr)}}
@media(max-width:767px){:where(#vmr-management-panel,#vmr-setup-screen) #vmr-tab-overview .vmr-server-details-grid{grid-template-columns:minmax(0,1fr)}
:where(#vmr-management-panel,#vmr-setup-screen) #vmr-tab-overview .border-end-custom{border-right:0!important;padding-right:0!important}}
:where(#vmr-management-panel,#vmr-setup-screen) #vmr-tab-overview .vmr-server-details-grid{gap:0;container-type:inline-size}
:where(#vmr-management-panel,#vmr-setup-screen) #vmr-tab-overview .vmr-server-details-grid>div:first-child{padding-right:20px}
:where(#vmr-management-panel,#vmr-setup-screen) #vmr-tab-overview .vmr-server-details-grid>div:last-child{padding-left:20px!important}
:where(#vmr-management-panel,#vmr-setup-screen) #vmr-tab-overview .vmr-server-details-grid .info-row{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.35fr);gap:12px;align-items:center;padding:12px 0;min-height:48px;box-sizing:border-box}
:where(#vmr-management-panel,#vmr-setup-screen) #vmr-tab-overview .vmr-server-details-grid .lbl{min-width:0;overflow-wrap:anywhere;line-height:1.5}
:where(#vmr-management-panel,#vmr-setup-screen) #vmr-tab-overview .vmr-server-details-grid .lbl>*{flex-shrink:0}
:where(#vmr-management-panel,#vmr-setup-screen) #vmr-tab-overview .vmr-server-details-grid .val{text-align:right;line-height:1.5;max-width:100%;font-variant-numeric:tabular-nums}
:where(#vmr-management-panel,#vmr-setup-screen) #vmr-tab-overview .vmr-server-details-grid .info-row>.d-flex{display:flex!important;justify-content:flex-end;gap:8px;min-width:0;max-width:100%;flex-wrap:wrap}
:where(#vmr-management-panel,#vmr-setup-screen) #vmr-tab-overview .vmr-server-details-grid .os-logo-badge{width:34px;height:30px;padding:3px;box-sizing:border-box;flex:0 0 34px;justify-content:center;box-shadow:none}
:where(#vmr-management-panel,#vmr-setup-screen) #vmr-tab-overview .vmr-server-details-grid .os-logo-img{display:block;width:100%;height:100%;max-width:100%;max-height:100%;object-fit:contain}
:where(#vmr-management-panel,#vmr-setup-screen) #vmr-tab-overview #vmr_uptime_val{color:inherit!important;font-weight:600!important}
@container(max-width:620px){:where(#vmr-management-panel,#vmr-setup-screen) #vmr-tab-overview .vmr-server-details-grid .info-row{grid-template-columns:minmax(0,1fr);gap:4px;align-content:start}
:where(#vmr-management-panel,#vmr-setup-screen) #vmr-tab-overview .vmr-server-details-grid .val{text-align:left}
:where(#vmr-management-panel,#vmr-setup-screen) #vmr-tab-overview .vmr-server-details-grid .info-row>.d-flex{justify-content:flex-start}}
@media(max-width:767px){:where(#vmr-management-panel,#vmr-setup-screen) #vmr-tab-overview .vmr-server-details-grid>div:first-child{padding-right:0}
:where(#vmr-management-panel,#vmr-setup-screen) #vmr-tab-overview .vmr-server-details-grid>div:last-child{padding-left:0!important}
:where(#vmr-management-panel,#vmr-setup-screen) #vmr-tab-overview .vmr-server-details-grid .info-row{grid-template-columns:minmax(0,1fr) minmax(0,1.35fr);gap:12px}
:where(#vmr-management-panel,#vmr-setup-screen) #vmr-tab-overview .vmr-server-details-grid .val{text-align:right}
:where(#vmr-management-panel,#vmr-setup-screen) #vmr-tab-overview .vmr-server-details-grid .info-row>.d-flex{justify-content:flex-end}}
@keyframes vmrPulse {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.4; transform: scale(0.85); }
}
.vmr-spin-circle {
    width: 20px;
    height: 20px;
    border: 2.5px solid rgba(255, 119, 0, 0.2);
    border-top: 2.5px solid #ff7700;
    border-radius: 50%;
    animation: vmrSpin 0.8s linear infinite;
    box-sizing: border-box;
}
.vmr-check-circle {
    width: 20px;
    height: 20px;
    background: transparent;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #a3e635;
    font-size: 16px;
    font-weight: bold;
}
.vmr-pulse-dot {
    animation: vmrPulse 1.8s infinite ease-in-out;
}


#primary-sidebar #Service_Details_Overview,
#primary-sidebar #Service_Details_Actions,
#primary-sidebar #Overview,
#primary-sidebar #Actions,
#secondary-sidebar #Actions,
#secondary-sidebar #Service_Details_Actions,
[data-menu-item="Service Details Overview"],
[data-menu-item="Service Details Actions"],
[data-menu-item="Overview"],
[data-menu-item="Actions"],
.sidebar .panel-sidebar:has([data-menu-item="Overview"]),
.sidebar .panel-sidebar:has([data-menu-item="Actions"]),
.sidebar .panel:has(.fa-star),
.sidebar .panel:has(.fa-wrench),
.sidebar .card:has(.fa-star),
.sidebar .card:has(.fa-wrench) {
    display: none !important;
}



#vmr-management-panel,#vmr-setup-screen{font-size:15px;line-height:1.5;--primary:var(--vmr-primary);--gold:var(--vmr-gold);--secondary:var(--vmr-secondary);--border:var(--vmr-border);--surface:var(--vmr-surface);--success:var(--vmr-success);--shadow-soft:var(--vmr-shadow-soft);--shadow-float:var(--vmr-shadow-float)}
#vmr-management-panel{text-align:left;width:100%;box-sizing:border-box}
#vmr-management-panel *{box-sizing:border-box}
#vmr-management-panel .d-flex{display:flex}
#vmr-management-panel .align-items-center{align-items:center}
#vmr-management-panel .justify-content-between{justify-content:space-between}
#vmr-management-panel .justify-content-center{justify-content:center}
#vmr-management-panel .gap-2{gap:8px}
#vmr-management-panel .fw-bold{font-weight:700!important}
#vmr-management-panel .mb-1{margin-bottom:4px}
#vmr-management-panel .mb-2{margin-bottom:8px}
#vmr-management-panel .mb-3{margin-bottom:16px}
#vmr-management-panel .mb-4{margin-bottom:24px}
#vmr-management-panel .mt-3{margin-top:16px}
#vmr-management-panel .ms-auto{margin-left:auto}
#vmr-management-panel .m-0{margin:0}
#vmr-management-panel .my-2{margin-top:8px;margin-bottom:8px}
#vmr-management-panel .text-secondary,#vmr-management-panel .text-muted{color:var(--vmr-secondary)!important}
#vmr-management-panel .text-dark{color:var(--vmr-primary)!important}
#vmr-management-panel .text-danger{color:var(--vmr-danger)!important}
#vmr-management-panel .small{font-size:13px}
#vmr-management-panel .vmr-icon{display:inline-block;vertical-align:middle;flex-shrink:0}
#vmr-management-panel .ny-nav .vmr-icon{width:16px;height:16px}
#vmr-management-panel .node-badge .vmr-icon,#vmr-management-panel .ip-pill .vmr-icon{width:14px;height:14px}
#vmr-management-panel .info-row .lbl .vmr-icon{width:16px;height:16px;opacity:.65}
#vmr-management-panel .btn-credential-action .vmr-icon{width:18px;height:18px}
#vmr-management-panel .info-header .badge{font-size:12px;line-height:1.3;border:1px solid var(--vmr-border);color:var(--vmr-primary);background:var(--vmr-bg-subtle);padding:4px 8px;border-radius:6px}
#vmr-management-panel .vmr-network-ring{display:flex;align-items:center;justify-content:center;border-radius:50%;background:var(--vmr-bg-subtle);border:1px solid var(--vmr-border);color:var(--vmr-secondary)}
#vmr-management-panel .service-card-pro>.bg-icon{width:120px;height:120px}
#vmr-management-panel .svc-pro-footer{text-align:left;gap:12px;flex-wrap:wrap}
#vmr-management-panel .svc-pro-footer .btn-renew-pro{font-size:12px;padding:7px 10px;color:var(--vmr-success)!important;border-color:rgba(16,185,129,.28);background:rgba(16,185,129,.12)}
#vmr-management-panel .svc-pro-footer .btn-renew-pro .vmr-icon{width:14px;height:14px}
#vmr-management-panel .action-item>.vmr-icon:last-child{width:16px;height:16px}
#vmr-management-panel .content-area{padding:24px;background:var(--vmr-surface);border:1px solid var(--vmr-border);border-radius:16px;box-shadow:var(--vmr-shadow-soft)}
#vmr-management-panel .content-area h5{font-size:18px;line-height:1.4;font-weight:700;color:var(--vmr-primary);margin-top:0}
#vmr-management-panel .table-responsive{overflow-x:auto;max-width:100%}
#vmr-management-panel .table-custom{border-collapse:collapse}
#vmr-management-panel .table-custom th{background:var(--vmr-bg-subtle);text-align:left}
#vmr-management-panel .table-custom td{text-align:left}
#vmr-management-panel .form-control-custom{display:block;min-height:42px}
#vmr-management-panel label{display:inline-block;font-weight:600;margin-bottom:8px}
#vmr-management-panel #vmr-tab-settings>.row{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:24px;margin:0}
#vmr-management-panel #vmr-tab-settings>.row>div{float:none;min-width:0;width:auto;max-width:none;padding:0}
#vmr-management-panel #vmr-tab-settings .content-area{height:100%;text-align:left}
#vmr-management-panel #vmr-tab-settings .border-danger-subtle{border-color:rgba(220,53,69,.25)}
#vmr-management-panel button:disabled{cursor:not-allowed;opacity:.5}
#vmr-management-panel :focus-visible{outline:2px solid var(--vmr-accent);outline-offset:3px}
@media(min-width:1400px){#main-body>.container:has(#vmr-management-panel){max-width:1380px;width:calc(100% - 48px)}}
@media(max-width:767px){#vmr-management-panel #vmr-tab-settings>.row{grid-template-columns:minmax(0,1fr)}#vmr-management-panel .ny-header{padding:20px}#vmr-management-panel .header-left{min-width:0;width:100%}#vmr-management-panel .server-title{overflow-wrap:anywhere}#vmr-management-panel .content-area{padding:18px}}

</style>
{/literal}

<div id="vmr-config" hidden data-uptime="{if isset($uptimeSeconds)}{$uptimeSeconds|escape}{/if}" data-status="{$runtimeStatus|escape}" data-ram="{$ramGb|escape}" data-running="{if $status eq 'running'}1{else}0{/if}" data-provisioning="{if $isProvisioning}1{else}0{/if}" data-token="{$csrfToken|escape}" data-console-origins="{$consoleOriginsJson|default:'[]'|escape}">
<span data-key="step1_base">{$LANG.vmr_step1_base|escape}</span>
<span data-key="step1_done">{$LANG.vmr_step1_done|escape}</span>
<span data-key="step2_base">{$LANG.vmr_step2_base|escape}</span>
<span data-key="step2_done">{$LANG.vmr_step2_done|escape}</span>
<span data-key="step3_base">{$LANG.vmr_step3_base|escape}</span>
<span data-key="step3_done">{$LANG.vmr_step3_done|escape}</span>
<span data-key="step4_base">{$LANG.vmr_step4_base|escape}</span>
<span data-key="step4_done">{$LANG.vmr_step4_done|escape}</span>
<span data-key="step5_base">{$LANG.vmr_step5_base|escape}</span>
<span data-key="step5_done">{$LANG.vmr_step5_done|escape}</span>
<span data-key="confirm_start">{$LANG.vmr_confirm_start|escape}</span>
<span data-key="confirm_restart">{$LANG.vmr_confirm_restart|escape}</span>
<span data-key="confirm_shutdown">{$LANG.vmr_confirm_shutdown|escape}</span>
<span data-key="confirm_stop">{$LANG.vmr_confirm_stop|escape}</span>
<span data-key="status_running">{$LANG.vmr_status_running|escape}</span>
<span data-key="status_stopped">{$LANG.vmr_status_stopped|escape}</span>
<span data-key="confirm_snapshot_delete">{$LANG.vmr_confirm_snapshot_delete|escape}</span>
<span data-key="confirm_snapshot_rollback">{$LANG.vmr_confirm_snapshot_rollback|escape}</span>
<span data-key="confirm_backup_restore">{$LANG.vmr_confirm_backup_restore|escape}</span>
<span data-key="confirm_backup_delete">{$LANG.vmr_confirm_backup_delete|escape}</span>
<span data-key="confirm_schedule_run">{$LANG.vmr_confirm_schedule_run|escape}</span>
<span data-key="confirm_target_refresh">{$LANG.vmr_confirm_target_refresh|escape}</span>
<span data-key="copied">{$LANG.vmr_copied|escape}</span>
<span data-key="days">{$LANG.vmr_days|escape}</span>
<span data-key="hours">{$LANG.vmr_hours|escape}</span>
<span data-key="minutes">{$LANG.vmr_minutes|escape}</span>
<span data-key="seconds">{$LANG.vmr_seconds|escape}</span>
<span data-key="no_snapshots_found">{$LANG.vmr_no_snapshots_found|escape}</span>
<span data-key="no_backups_found">{$LANG.vmr_no_backups_found|escape}</span>
<span data-key="no_activity_found">{$LANG.vmr_no_activity_found|escape}</span>
<span data-key="no_ips_found">{$LANG.vmr_no_ips_found|escape}</span>
<span data-key="no_targets_found">{$LANG.vmr_no_targets_found|escape}</span>
<span data-key="not_defined">{$LANG.vmr_not_defined|escape}</span>
<span data-key="processing">{$LANG.vmr_processing|escape}</span>
<span data-key="connection_error">{$LANG.vmr_connection_error|escape}</span>
<span data-key="msg_snapshot_created">{$LANG.vmr_msg_snapshot_created|escape}</span>
<span data-key="msg_snapshot_deleted">{$LANG.vmr_msg_snapshot_deleted|escape}</span>
<span data-key="msg_snapshot_rollbacked">{$LANG.vmr_msg_snapshot_rollbacked|escape}</span>
<span data-key="msg_backup_created">{$LANG.vmr_msg_backup_created|escape}</span>
<span data-key="msg_backup_restored">{$LANG.vmr_msg_backup_restored|escape}</span>
<span data-key="msg_backup_deleted">{$LANG.vmr_msg_backup_deleted|escape}</span>
<span data-key="msg_schedule_run">{$LANG.vmr_msg_schedule_run|escape}</span>
<span data-key="msg_target_refreshed">{$LANG.vmr_msg_target_refreshed|escape}</span>
<span data-key="pending_start">{$LANG.vmr_pending_start|escape}</span>
<span data-key="pending_reboot">{$LANG.vmr_pending_reboot|escape}</span>
<span data-key="pending_shutdown">{$LANG.vmr_pending_shutdown|escape}</span>
<span data-key="pending_stop">{$LANG.vmr_pending_stop|escape}</span>
<span data-key="pending_general">{$LANG.vmr_pending_general|escape}</span>
<span data-key="snapshot_rollback_btn">{$LANG.vmr_snapshot_rollback_btn|escape}</span>
<span data-key="snapshot_delete_btn">{$LANG.vmr_snapshot_delete_btn|escape}</span>
<span data-key="backup_delete_btn">{$LANG.vmr_backup_delete_btn|escape}</span>
<span data-key="chart_no_data">{$LANG.vmr_chart_no_data|escape}</span>
<span data-key="backup_restore_btn">{$LANG.vmr_backup_restore_btn|escape}</span>
<span data-key="edit_ptr_btn">{$LANG.vmr_edit_ptr_btn|escape}</span>
<span data-key="chart_download">{$LANG.vmr_chart_download|escape}</span>
<span data-key="chart_upload">{$LANG.vmr_chart_upload|escape}</span>
<span data-key="admin_password">{$LANG.vmr_admin_password|default:'Administrator Parolası'|escape}</span>
<span data-key="root_password">{$LANG.vmr_root_password|escape}</span>
<span data-key="rdp_ready_wait">{$LANG.vmr_rdp_ready_wait|default:'Sunucu açılıyor; Windows Uzak Masaüstü (RDP) erişiminin hazır olması bekleniyor...'|escape}</span>
</div>
{literal}
<script>
(function () {
    'use strict';
    var config = document.getElementById('vmr-config');
    if (!config) return;
    var vmrLang = {}, vmrIsRunning = config.dataset.running === '1';
    var moduleTabs = ['overview','graphics','snapshots','backups','network','activity','settings'];
    var initialTab = new URL(window.location.href).searchParams.get('vmr_tab') || (window.location.hash || '').slice(1);
    function moduleTabUrl(tab) {
        var url = new URL(window.location.href);
        url.searchParams.set('vmr_tab', tab);
        if (moduleTabs.indexOf(url.hash.slice(1)) >= 0) url.hash = '';
        return url;
    }
    // Native WHMCS also uses fragments for its enclosing tabs. Migrate old module links.
    if (moduleTabs.indexOf((window.location.hash || '').slice(1)) >= 0)
        history.replaceState(null, '', moduleTabUrl(initialTab).toString());
    // Duration comes from provider runtime, never from the browser's wall clock.
    function createUptimeClock() {
        var seconds = null, measuredAt = 0, status = 'unknown';
        return {
            sync: function (state, value) {
                status = String(state || 'unknown').toLowerCase();
                seconds = value !== null && value !== undefined && value !== '' && typeof value !== 'boolean' && Number.isFinite(Number(value)) && Number(value) >= 0 ? Math.floor(Number(value)) : null;
                measuredAt = performance.now();
            },
            label: function () {
                if (performance.now() - measuredAt > 90000) return 'Ölçüm alınamadı';
                if (['stopped', 'shutdown', 'offline'].indexOf(status) >= 0) return 'Kapalı';
                if (['running', 'active'].indexOf(status) < 0 || seconds === null) return 'Ölçüm alınamadı';
                var value = seconds + Math.max(0, Math.floor((performance.now() - measuredAt) / 1000));
                return Math.floor(value / 86400) + ' gün ' + Math.floor(value % 86400 / 3600) + ' sa ' + Math.floor(value % 3600 / 60) + ' dk ' + value % 60 + ' sn';
            }
        };
    }
    var uptimeClock = createUptimeClock(), vmrIsPasswordVisible = false;
    uptimeClock.sync(config.dataset.status, config.dataset.uptime);
    var allowedOrigins = [];
    try { allowedOrigins = JSON.parse(config.dataset.consoleOrigins); } catch (e) {}
    config.querySelectorAll('[data-key]').forEach(function (node) { vmrLang[node.dataset.key] = node.textContent; });
    function text(id, value) { var el = document.getElementById(id); if (el) el.textContent = String(value == null ? '—' : value); }
    function el(tag, value, cls) { var n = document.createElement(tag); if (value != null) n.textContent = String(value); if (cls) n.className = cls; return n; }
    function actionButton(label, action, id, cls) {
        var b = el('button', label, cls || 'btn-snap-rollback'); b.type = 'button'; b.dataset.vmrAction = action; b.dataset.id = String(id || ''); return b;
    }
    function urlFor(action) {
        var url = new URL(window.location.href); url.hash = ''; url.searchParams.delete('vmr_msg'); url.searchParams.delete('vmrobot_ajax'); url.searchParams.delete('_t');
        if (action) url.searchParams.set('vmrobot_ajax', action);
        return url;
    }
    function vmrReadJsonResponse(response) {
        return response.text().then(function (body) {
            if (response.status === 401 || response.status === 403 || response.redirected) {
                throw new Error('Oturum veya işlem yetkisi doğrulanamadı. Sayfayı yenileyip tekrar giriş yapın.');
            }
            if (!response.ok) throw new Error('Sunucu isteği tamamlayamadı (HTTP ' + response.status + ').');
            var value;
            try { value = JSON.parse(body.replace(/^\uFEFF/, '').trim()); }
            catch (error) { throw new Error('Sunucudan geçerli yanıt alınamadı. Oturumunuzu ve hizmet durumunu kontrol etmek için sayfayı yenileyin.'); }
            if (!value || typeof value !== 'object' || Array.isArray(value)) throw new Error('Sunucudan geçerli işlem yanıtı alınamadı.');
            return value;
        });
    }

    function request(action, data, mutate) {
        var timeout = !mutate && action === 'get_backups' ? 65000 : !mutate && ['get_ip_addresses','get_rdns'].indexOf(action) >= 0 ? 60000 : 25000;
        var ctrl = new AbortController(), timer = setTimeout(function () { ctrl.abort(); }, timeout);
        var opts = {method: mutate ? 'POST' : 'GET', credentials: 'same-origin', cache: 'no-store', signal: ctrl.signal, headers: {'X-Requested-With': 'XMLHttpRequest'}};
        var url = urlFor(mutate ? null : action);
        if (mutate) {
            if (!config.dataset.token) { clearTimeout(timer); return Promise.reject(new Error('Security token missing. Reload the page.')); }
            var form = data instanceof FormData ? data : new FormData();
            if (!(data instanceof FormData)) Object.keys(data || {}).forEach(function (key) { form.set(key, data[key]); });
            form.delete('vmrobot_action'); form.set('vmrobot_ajax', action); form.set('token', config.dataset.token); opts.body = form;
        }
        return fetch(url.toString(), opts).then(vmrReadJsonResponse)
            .then(function (r) { if (!r || typeof r !== 'object' || r.success === false) { var err = new Error((r && r.error) || 'Invalid response'); err.response = r; throw err; } return r; })
            .catch(function (error) { if (error.name === 'AbortError') throw new Error('Yanıt bekleme süresi doldu. İşlem arka planda devam ediyor olabilir; tekrar göndermeden önce durumu yenileyin.'); throw error; })
            .finally(function () { clearTimeout(timer); });
    }
    window.vmrShowAlert = function (tab, message, bad) {
        var box = document.getElementById('vmr-' + tab + '-alert'), target = document.getElementById('vmr-' + tab + '-alert-text');
        if (!box || !target) return window.vmrShowGlobalAlert(message, bad);
        target.textContent = message; box.className = 'alert-box ' + (bad ? 'error' : 'success') + ' mb-3'; box.style.display = 'flex';
    };
    window.vmrShowGlobalAlert = function (message, bad) {
        var box = document.getElementById('vmr-ajax-alert'); text('vmr-ajax-alert-text', message);
        if (box) { box.className = 'alert-box ' + (bad ? 'error' : 'success'); box.style.display = 'flex'; } else alert(message);
    };
    window.vmrCleanReload = function () { window.location.replace(urlFor(null).toString()); };
    window.vmrTogglePassword = function (password) {
        vmrIsPasswordVisible = !vmrIsPasswordVisible; text('vmr_pass_val', vmrIsPasswordVisible ? password : '••••••••');
        var p = document.getElementById('vmr_pass_val'); if (p) p.classList.toggle('password-mask', !vmrIsPasswordVisible);
    };
    window.vmrCopy = function (value, btn) {
        if (!navigator.clipboard) return vmrShowGlobalAlert('Clipboard unavailable', true);
        navigator.clipboard.writeText(String(value)).then(function () {
            var saved = Array.from(btn.childNodes).map(function (n) { return n.cloneNode(true); });
            btn.replaceChildren(el('span', vmrLang.copied || 'Copied'));
            setTimeout(function () { btn.replaceChildren.apply(btn, saved); }, 1800);
        }).catch(function () { vmrShowGlobalAlert('Clipboard unavailable', true); });
    };
    function uptime() { text('vmr_uptime_val', uptimeClock.label()); }
    var liveBusy = false, liveActive = true;
    function refreshLiveDetails() {
        if (liveBusy || !liveActive || document.hidden) return;
        liveBusy = true;
        request('get_live_details').then(function (res) {
            if (!res.success) throw new Error('Durum alınamadı');
            uptimeClock.sync(res.status, res.uptime);
            vmrIsRunning = ['running','active'].indexOf(res.status) >= 0;
            if (res.access_protocol && res.access_port) {
                text('vmr_live_access_val', res.access_protocol + ' :' + res.access_port);
                var cp = document.getElementById('vmr_live_custom_port_badge');
                if (cp) cp.style.display = res.is_custom_port ? 'inline-block' : 'none';
                var cc = document.getElementById('vmr_live_connect_copy');
                if (cc && res.connect_hint) { cc.dataset.copy = res.connect_hint; cc.title = res.connect_hint; cc.style.display = ''; }
            }
            if (res.ci_user) text('vmr_live_user_val', res.ci_user);
            if (typeof res.is_windows === 'boolean') text('vmr_live_pass_lbl', res.is_windows ? (vmrLang.admin_password || 'Administrator Parolası') : (vmrLang.root_password || 'Root Parolası'));
            if (res.os_name) text('vmr_live_os_name', res.os_name);
            if (res.ip) { text('vmr_live_ip_val', res.ip); text('vmr_live_info_ip', res.ip); }
            if (res.need_reload === true) setTimeout(vmrCleanReload, 1000);
            uptime();
        }).catch(function () { uptimeClock.sync('unknown', null); uptime(); }).finally(function () { liveBusy = false; });
    }
    uptime(); var uptimeTimer = setInterval(uptime, 1000), liveTimer = null;
    window.addEventListener('pagehide', function () { liveActive = false; clearInterval(uptimeTimer); clearInterval(liveTimer); });
    window.addEventListener('pageshow', function (event) {
        if (!event.persisted) return;
        liveActive = true;
        clearInterval(uptimeTimer); clearInterval(liveTimer);
        uptimeTimer = setInterval(uptime, 1000);
        if (config.dataset.provisioning !== '1') { liveTimer = setInterval(refreshLiveDetails, 15000); refreshLiveDetails(); }
    });
    document.addEventListener('visibilitychange', function () { if (!document.hidden && config.dataset.provisioning !== '1') refreshLiveDetails(); });
    function row(values) { var tr = el('tr'); values.forEach(function (v) { var td = el('td'); if (v instanceof Node) td.appendChild(v); else td.textContent = String(v == null || v === '' ? '—' : v); tr.appendChild(td); }); return tr; }
    function emptyRow(tbody, columns, message) { var td = el('td', message, 'text-center py-4 text-secondary'); td.colSpan = columns; var tr = el('tr'); tr.appendChild(td); tbody.replaceChildren(tr); }
    function refreshTable(id, action, key, columns, renderer, empty) {
        var body = document.getElementById(id); if (!body) return;
        request(action).then(function (res) {
            if (!Array.isArray(res[key])) throw new Error('Invalid list response');
            if (!res[key].length) return emptyRow(body, columns, empty || '—');
            var frag = document.createDocumentFragment(); res[key].forEach(function (item) { frag.appendChild(renderer(item)); }); body.replaceChildren(frag);
        }).catch(function (e) { vmrShowGlobalAlert(e.message, true); });
    }
    window.vmrRefreshSnapshotsTable = function () {
        refreshTable('vmr-snapshots-tbody', 'get_snapshots', 'snapshots', 5, function (sn) {
            var actions = el('div'); actions.appendChild(actionButton(vmrLang.snapshot_rollback_btn || 'Restore', 'rollback_snapshot', sn.name)); actions.appendChild(actionButton(vmrLang.snapshot_delete_btn || 'Delete', 'delete_snapshot', sn.name, 'btn-snap-delete'));
            return row([sn.name, sn.description, sn.with_memory ? 'RAM + Disk' : 'Disk', sn.date, actions]);
        }, vmrLang.no_snapshots_found);
    };
    function applyBackupStatusUi(st) {
        var banner = document.getElementById('vmr-backup-status-banner');
        var bannerText = document.getElementById('vmr-backup-status-banner-text');
        var createBtn = document.getElementById('vmr-backup-create-btn');
        var canCreate = st.can_create !== false;
        if (createBtn) createBtn.disabled = !canCreate;
        if (banner && bannerText) {
            if (st.state !== 'ok' || (st.message && !canCreate)) {
                bannerText.textContent = st.message || 'Yedekleme işlemi şu anda kullanılamıyor.';
                banner.className = 'alert-box ' + (st.state === 'ok' ? 'warning' : 'error') + ' mb-3';
                banner.style.display = 'flex';
            } else {
                banner.style.display = 'none';
            }
        }
        return canCreate;
    }
    window.vmrRefreshBackupsTable = function () {
        var body = document.getElementById('vmr-backups-tbody');
        var createBtn = document.getElementById('vmr-backup-create-btn');
        if (!body) return;
        request('get_backups').then(function (res) {
            var st = (res && typeof res.backup_status === 'object' && res.backup_status) ? res.backup_status : {state: 'ok', can_create: true, can_manage: true, message: ''};
            applyBackupStatusUi(st);
            var canManage = st.can_manage !== false;
            if (st.state !== 'ok') {
                return emptyRow(body, 6, st.message || 'Yedekleme bilgisi alınamadı.');
            }
            if (!Array.isArray(res.backups)) throw new Error('Invalid list response');
            if (!res.backups.length) return emptyRow(body, 6, vmrLang.no_backups_found || '—');
            var frag = document.createDocumentFragment();
            res.backups.forEach(function (bk) {
                var actions = el('div');
                if (canManage && bk.id && bk.manageable) {
                    actions.appendChild(actionButton(vmrLang.backup_restore_btn || 'Restore', 'restore_backup', bk.id));
                    actions.appendChild(actionButton(vmrLang.backup_delete_btn || 'Delete', 'delete_backup', bk.id, 'btn-snap-delete'));
                }
                frag.appendChild(row([bk.target, bk.name, bk.size, bk.date, bk.status_label || bk.status || '—', actions]));
            });
            body.replaceChildren(frag);
        }).catch(function (e) {
            if (createBtn) createBtn.disabled = true;
            vmrShowAlert('backup', e.message, true);
        });
    };
    window.vmrRefreshActivityLogsTable = function () {
        refreshTable('vmr-activity-tbody', 'get_activity_logs', 'logs', 5, function (log) { return row([log.action, log.description, log.ip, log.date, log.status_label || log.status]); }, vmrLang.no_activity_found);
    };
    window.vmrRefreshIpTable = function () {
        refreshTable('vmr-ip-addresses-tbody', 'get_ip_addresses', 'ip_addresses', 6, function (ip) {
            var b = actionButton(vmrLang.edit_ptr_btn || 'Edit PTR', 'ptr', ip.id); b.disabled = !ip.id || ip.manageable === false; b.title = ip.ptr_unavailable_reason || ''; b.dataset.ip = String(ip.ip || ''); b.dataset.ptr = String(ip.ptr || '');
            return row([ip.ip, ip.type, ip.subnet, ip.gateway, ip.ptr || ip.ptr_unavailable_reason, b]);
        }, vmrLang.no_ips_found);
    };
    function mutate(action, data, btn, tab, message, refresh) {
        var keepDisabled = false;
        if (btn) btn.disabled = true;
        return request(action, data, true).then(function (res) { vmrShowAlert(tab, res.message || message || 'Request accepted', false); if (refresh) refresh(); return res; })
            .catch(function (e) {
                if (e && e.response && typeof e.response.backup_status === 'object' && e.response.backup_status) {
                    var canCreate = applyBackupStatusUi(e.response.backup_status);
                    if (btn && btn.id === 'vmr-backup-create-btn' && !canCreate) keepDisabled = true;
                }
                vmrShowAlert(tab, e.message, true);
            })
            .finally(function () { if (btn && !keepDisabled) btn.disabled = false; });
    }
    window.vmrCreateSnapshot = function (event, form) { event.preventDefault(); mutate('create_snapshot', new FormData(form), form.querySelector('[type=submit]'), 'snapshot', vmrLang.msg_snapshot_created, vmrRefreshSnapshotsTable); return false; };
    window.vmrCreateBackup = function (event, form) { event.preventDefault(); mutate('create_backup', new FormData(form), form.querySelector('[type=submit]'), 'backup', vmrLang.msg_backup_created, vmrRefreshBackupsTable); return false; };
    window.vmrOpenEditPtr = function (ip, id, ptr) {
        var ipEl = document.getElementById('vmr_rdns_ip_display'), idEl = document.getElementById('vmr_rdns_address_input'), ptrEl = document.getElementById('vmr_rdns_ptr_input');
        if (ipEl) ipEl.value = ip; if (idEl) idEl.value = id; if (ptrEl) { ptrEl.value = ptr || ''; ptrEl.focus(); }
    };
    window.vmrSendAction = function (action, message, btn) {
        if (['start','stop','shutdown','reboot'].indexOf(action) < 0 || !confirm(message || 'Continue?')) return;
        // A command acknowledgement does not prove the final VM power state.
        mutate('power_action', {power_action: action}, btn, 'ajax', vmrLang.pending_general || 'Command accepted; waiting for server state.', vmrRefreshActivityLogsTable)
            .then(function (res) { if (res) { uptimeClock.sync('unknown', null); uptime(); setTimeout(vmrCleanReload, 3000); } });
    };
    window.vmrOpenVnc = function () {
        var btn = document.querySelector('.btn-vnc'); if (btn) btn.disabled = true;
        request('open_console', {}, true).then(function (res) {
            var target = new URL(res.url);
            var serverOriginOk = (typeof res.origin === 'string' && res.origin === target.origin);
            var originAllowed = (Array.isArray(allowedOrigins) && allowedOrigins.indexOf(target.origin) >= 0) || serverOriginOk;
            if (target.protocol !== 'https:' || target.username || target.password || target.hash || !/^\/console\/[a-f0-9]{8}(?:-[a-f0-9]{4}){3}-[a-f0-9]{12}$/i.test(target.pathname) || !/^\?k=[A-Za-z0-9]{48}$/.test(target.search) || !originAllowed) throw new Error('Untrusted console address');
            var link = el('a', 'Open VNC console'); link.href = target.href; link.target = '_blank'; link.rel = 'noopener noreferrer'; link.referrerPolicy = 'no-referrer';
            var box = document.getElementById('vmr-ajax-alert-text'), alertBox = document.getElementById('vmr-ajax-alert');
            if (box && alertBox) { box.replaceChildren(link); alertBox.className = 'alert-box success'; alertBox.style.display = 'flex'; }
            if (!box || !alertBox) throw new Error('Konsol bağlantısı gösterilemedi. Sayfayı yenileyin.');
        }).catch(function (e) { vmrShowGlobalAlert(e.message, true); })
          .finally(function () { if (btn) btn.disabled = false; });
    };
    document.addEventListener('click', function (event) {
        var b = event.target.closest('[data-vmr-action]'); if (!b) return; event.preventDefault();
        var a = b.dataset.vmrAction;
        if (a === 'power') return vmrSendAction(b.dataset.power, b.dataset.confirm, b);
        if (a === 'console') return vmrOpenVnc();
        if (a === 'password') return vmrTogglePassword(b.dataset.password);
        if (a === 'copy') return vmrCopy(b.dataset.copy, b);
        if (a === 'ptr') return vmrOpenEditPtr(b.dataset.ip, b.dataset.id, b.dataset.ptr);
        var mapping = {
            delete_snapshot: ['vmr_snapshot_name', 'snapshot', vmrLang.confirm_snapshot_delete, vmrLang.msg_snapshot_deleted, vmrRefreshSnapshotsTable],
            rollback_snapshot: ['vmr_snapshot_name', 'snapshot', vmrLang.confirm_snapshot_rollback, vmrLang.msg_snapshot_rollbacked, vmrRefreshSnapshotsTable],
            restore_backup: ['vmr_backup_id', 'backup', vmrLang.confirm_backup_restore, vmrLang.msg_backup_restored, vmrRefreshBackupsTable],
            delete_backup: ['vmr_backup_id', 'backup', vmrLang.confirm_backup_delete, vmrLang.msg_backup_deleted, vmrRefreshBackupsTable]
        };
        if (!mapping[a]) return; var spec = mapping[a]; if (!confirm(spec[2] || 'Continue?')) return; var data = {}; data[spec[0]] = b.dataset.id; mutate(a, data, b, spec[1], spec[3], spec[4]);
    });
    document.addEventListener('submit', function (event) {
        var form = event.target;
        if (form.dataset.vmrConfirm && !confirm(form.dataset.vmrConfirm)) event.preventDefault();
    });
    window.vmrShowTab = function (tab, nav) {
        if (moduleTabs.indexOf(tab) < 0) return;
        document.querySelectorAll('.vmr-tab-content').forEach(function (n) { n.style.display = 'none'; }); document.querySelectorAll('.nav-link-c').forEach(function (n) { n.classList.remove('active'); });
        var panel = document.getElementById('vmr-tab-' + tab); if (panel) panel.style.display = 'block'; var button = nav || document.getElementById('vmr-nav-' + tab); if (button) button.classList.add('active');
        history.replaceState(null, '', moduleTabUrl(tab).toString());
        if (tab === 'graphics') vmrFetchRealMetrics(); if (tab === 'snapshots') vmrRefreshSnapshotsTable(); if (tab === 'backups') vmrRefreshBackupsTable(); if (tab === 'network') vmrRefreshIpTable(); if (tab === 'activity') vmrRefreshActivityLogsTable(); if (tab === 'settings') vmrLoadTemplates();
    };
    var rawMetrics = null, activeFilter = 'daily';
    function numeric(value) { if (value == null || value === '') return null; var n = Number(value); return Number.isFinite(n) && n >= 0 ? n : null; }
    function draw(id, series, color) {
        var canvas = document.getElementById(id); if (!canvas) return; var context = canvas.getContext('2d');
        var width = Math.max(240, canvas.parentElement.clientWidth), height = 180; canvas.width = width; canvas.height = height; context.clearRect(0,0,width,height);
        var known = series.filter(function (v) { return v != null; });
        if (!known.length) { context.fillStyle = '#64748b'; context.font = '14px sans-serif'; context.fillText(vmrLang.chart_no_data || 'No recorded data', 12, 24); return; }
        var max = Math.max.apply(Math, known.concat([1])); context.strokeStyle = color; context.lineWidth = 2; context.beginPath(); var segment = false;
        series.forEach(function (v, i) { if (v == null) { segment = false; return; } var x = 12 + i * (width - 24) / Math.max(series.length - 1,1), y = height - 16 - v / max * (height - 32); if (segment) context.lineTo(x,y); else context.moveTo(x,y); segment = true; }); context.stroke();
        if (series.length === 1 && series[0] != null) { context.fillStyle = color; context.beginPath(); context.arc(12, height - 16 - series[0] / max * (height - 32), 3, 0, Math.PI * 2); context.fill(); }
    }
    function renderMetrics(data) {
        var runtime = data.runtime || {}, points = Array.isArray(data.points) ? data.points : [];
        var cutoff = Date.now() / 1000 - (activeFilter === 'hourly' ? 3600 : activeFilter === 'weekly' ? 604800 : 86400);
        points = points.filter(function (p) { return numeric(p.time) != null && Number(p.time) >= cutoff; });
        draw('vmrCpuChart', points.map(function (p) { return numeric(p.cpu_percent); }), '#f97316');
        draw('vmrRamChart', points.map(function (p) { return numeric(p.memory_percent); }), '#3b82f6');
        draw('vmrNetChart', points.map(function (p) { var v = numeric(p.net_in_bytes_per_second); return v == null ? null : v * 8 / 1048576; }), '#10b981');
        draw('vmrDiskChart', points.map(function (p) { var v = numeric(p.disk_io_bytes); return v == null ? null : v / 1024; }), '#64748b');
        text('vmr-cpu-badge', numeric(runtime.cpu_percent) == null ? '—' : '%' + runtime.cpu_percent);
        text('vmr-ram-badge', numeric(runtime.memory_percent) == null ? '—' : '%' + runtime.memory_percent);
        var latest = points.length ? points[points.length - 1] : {}, netIn = numeric(latest.net_in_bytes_per_second), netOut = numeric(latest.net_out_bytes_per_second);
        text('vmr-net-badge', netIn == null || netOut == null ? '—' : '↓ ' + (netIn * 8 / 1048576).toFixed(2) + ' Mb/s ↑ ' + (netOut * 8 / 1048576).toFixed(2) + ' Mb/s');
        text('vmr_net_val', netIn == null ? '—' : (netIn * 8 / 1048576).toFixed(2) + ' Mb/s');
        text('vmr-disk-badge', numeric(latest.disk_io_bytes) == null ? '—' : (latest.disk_io_bytes / 1024).toFixed(1) + ' KB');
        var bars = document.querySelectorAll('#vmr_spark_bars .spark-bar'), network = points.slice(-bars.length).map(function (p) { return numeric(p.net_in_bytes_per_second); }), maxNet = Math.max.apply(Math,network.filter(function(v){return v!=null;}).concat([1]));
        bars.forEach(function (b,i) { b.style.height = network[i] == null ? '0%' : (network[i] / maxNet * 100) + '%'; });
    }
    function vmrFetchRealMetrics() { request('get_metrics').then(function (res) { rawMetrics = res.data || {}; renderMetrics(rawMetrics); }).catch(function(e) { vmrShowGlobalAlert(e.message,true); }); }
    window.vmrSetFilter = function (filter, button) { if (['hourly','daily','weekly'].indexOf(filter) < 0) return; activeFilter = filter; document.querySelectorAll('.filter-btn').forEach(function(b){b.classList.remove('active');}); if(button)button.classList.add('active'); if(rawMetrics)renderMetrics(rawMetrics); else vmrFetchRealMetrics(); };
    window.vmrRefreshCharts = vmrFetchRealMetrics;
    window.vmrLoadTemplates = function () {
        var select = document.getElementById('vmr_reinstall_template_select'); if (!select || select.dataset.loaded === 'true') return;
        request('get_templates').then(function (res) { if (!Array.isArray(res.templates)) throw new Error('Invalid template list'); var fragment = document.createDocumentFragment(); var placeholder = el('option','Select operating system'); placeholder.value = ''; fragment.appendChild(placeholder); res.templates.forEach(function(t){var opt=el('option',t.name);opt.value=t.id;fragment.appendChild(opt);});select.replaceChildren(fragment);select.dataset.loaded='true'; }).catch(function(e){vmrShowGlobalAlert(e.message,true);});
    };
    function renderSteps(step) {
        for (var i=1;i<=5;i++) { var box=document.getElementById('vmr-step-'+i);if(!box)continue;var title=box.querySelector('.vmr-step-title'),icon=box.querySelector('.vmr-step-icon');if(title)title.textContent=vmrLang['step'+i+(i<step?'_done':'_base')]||'';if(icon)icon.replaceChildren(el('div',i<step?'✓':'',i<step?'vmr-check-circle':i===step?'vmr-spin-circle':'vmr-circle')); }
    }
    function pollError(message) { var box=document.getElementById('vmr-setup-error-box');text('vmr-setup-error-text',message);if(box)box.style.display='block';var indicator=document.getElementById('vmr-live-indicator');if(indicator)indicator.style.display='none'; }
    if (config.dataset.provisioning === '1') {
        var active=true, errors=0, attempts=0, started=Date.now(), maxStep=1;
        window.addEventListener('pagehide',function(){active=false;});
        function poll() {
            if(!active)return;
            if(++attempts>900 || Date.now()-started>2700000){active=false;pollError('Status monitoring timed out. Reload to continue checking; no new server will be created.');return;}
            request('poll_status').then(function(res){
                if(!active)return;
                if(res.status==='failed'||res.status==='error'){active=false;pollError(res.error||'Provisioning failed');return;}
                if(res.status==='searching')throw new Error('Provider status unavailable');
                if(!res.status)throw new Error('Invalid provisioning status');
                errors=0;maxStep=Math.max(maxStep,Math.min(5,Number(res.step)||1));renderSteps(maxStep);
                var ar=res.access_ready!==undefined?res.access_ready:res.accessReady;
                var accessReady=ar===true||ar===1||ar==='true'||ar==='1';
                if(res.ready===true&&accessReady&&['running','stopped','shutdown'].indexOf(res.status)>=0){active=false;renderSteps(6);text('vmr-live-text','Server ready');setTimeout(vmrCleanReload,1200);return;}
                var waitMsg = (res.is_windows && res.status === 'running' && !accessReady) ? (vmrLang.rdp_ready_wait || vmrLang['step'+maxStep+'_base']) : (vmrLang['step'+maxStep+'_base'] || vmrLang.processing || 'Provisioning…');
                text('vmr-live-text', waitMsg);setTimeout(poll,3000);
            }).catch(function(e){if(!active)return;if(++errors>=5){active=false;pollError(e.message||'Connection unavailable');return;}setTimeout(poll,2000*errors+1000);});
        }
        renderSteps(1);poll();
        window.addEventListener('pageshow',function(event){if(event.persisted&&!active){active=true;poll();}});
    } else {
        vmrFetchRealMetrics();
        refreshLiveDetails(); liveTimer = setInterval(refreshLiveDetails, 15000);
        if(initialTab)vmrShowTab(initialTab);
    }
})();
</script>
{/literal}
