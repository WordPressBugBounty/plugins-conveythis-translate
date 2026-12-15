<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ConveyThis WordPress admin UI pilot — TEST BUILD.
// The ct-wp-pilot class below scopes app/widget/css/ct-admin-pilot.css to this
// plugin's own screen. Nothing in that stylesheet can reach wp-admin or another
// plugin. Remove the class and the pilot styling is gone; no markup and no
// behaviour depends on it.
?>
<div class="wrap ct-wp-pilot">

    <?php require_once(CONVEY_PLUGIN_ROOT_PATH . 'app/views/layout/expired-message.php'); ?>

    <div class="settings-block">
        <form method="post" class="conveythis-widget-option-form w-100" id="conveythis-settings-form">
            <?php
            wp_nonce_field('conveythis_ajax_save', 'conveythis_nonce');
            settings_fields('my-plugin-settings-group');
            do_settings_sections('my-plugin-settings-group');
            // Tells the save handler which rule lists really loaded on this page.
            // A list that failed to load shows as empty, and saving an empty list
            // deletes the rules on the API, so the handler skips those.
            // Kept here, outside .paid-function: settings.js disables the inputs
            // in those blocks on the Free plan and disabled inputs are not posted.
            foreach (['exclusions', 'glossary', 'exclusion_blocks'] as $ct_rule_list) {
                echo '<input type="hidden" name="' . esc_attr($ct_rule_list) . '_loaded" value="' . (!empty($this->variables->rules_loaded[$ct_rule_list]) ? '1' : '0') . '">';
            }
            ?>
            <div class="main-block">
                <!--Head block-->
                <div class="d-flex justify-content-between align-items-center">
                    <div class="">
                        <div>
                            <a href="https://www.conveythis.com/" target="_blank"><img src="<?php echo esc_url(CONVEY_PLUGIN_PATH); ?>app/widget/images/logo-convey.png" alt="ConveyThis"></a>
                        </div>
                    </div>
                    <div class="text-end text-dark d-none" id="plan_info">
                        <div>
                            <span>Your plan: </span> <a href="https://app.conveythis.com/dashboard/pricing/" target="_blank"><span id="plan_name" class="fw-bold"></span> </a>
                        </div>

                        <div id="trial_days_info" class="d-none alert alert-warning mt-1">
                            <span>
                                <span id="trial_days" class="fw-bold"></span>
                                 <span id="trial_days_message"></span>
                            </span>
                        </div>

                    </div>
                </div>
                <?php
                // ConveyThis admin UI — status strip.
                // Presentation only. Every id below is new and referenced by
                // nothing except the small block in settings.js that fills in
                // the plan allowances; removing this changes no behaviour.
                $ct_host    = preg_replace('#^https?://#', '', rtrim(home_url(), '/'));
                $ct_targets = is_array($this->variables->target_languages)
                    ? count($this->variables->target_languages) : 0;
                $ct_linked  = !empty($this->variables->api_key);
                ?>
                <div class="ct-wp-status">
                    <div class="ct-wp-status__site">
                        <span class="ct-wp-status__dot<?php echo $ct_linked ? '' : ' is-off'; ?>" aria-hidden="true"></span>
                        <span class="ct-wp-status__host"><?php echo esc_html($ct_host); ?></span>
                        <span class="ct-wp-status__state"><?php
                            echo esc_html($ct_linked ? __('Connected', 'conveythis-translate')
                                                     : __('Not connected', 'conveythis-translate')); ?></span>
                    </div>
                    <?php
                    // The language allowance is a shared pool. The API's
                    // Recount::recountLanguages() sets tbl_accounts.languages_count
                    // to count(array_unique(target_languages)) across every ACTIVE
                    // domain on the account, and Controller/Website.php:330
                    // enforces the plan allowance against exactly that number.
                    // Checked against production: it matches the distinct union
                    // for 143 of 145 multi-domain accounts.
                    //
                    // So the numerator here is the account-wide distinct count,
                    // not this site's selection — otherwise the figure would say
                    // "1 of 14" on a fresh site whose account already has 14 in
                    // use, which is the reading that caused the confusion.
                    $ct_acct_langs = $this->variables->account_languages_count;
                    $ct_langs_known = is_int($ct_acct_langs) && $ct_acct_langs >= 0;
                    // Recount filters on is_active = 1, so a deactivated site's
                    // languages stop counting. Without saying "active" the figure
                    // looks wrong to anyone counting their sites by hand.
                    $ct_pool = __('Distinct languages across your ACTIVE sites. This is the number your plan allowance is checked against — languages on a deactivated site no longer count.', 'conveythis-translate');
                    ?>
                    <?php if ($ct_langs_known) : ?>
                    <div class="ct-wp-status__metric ct-wp-status__metric--langs" title="<?php echo esc_attr($ct_pool); ?>">
                        <span class="k"><?php echo esc_html(__('Languages, active sites', 'conveythis-translate')); ?></span>
                        <span class="v"><b><?php echo (int) $ct_acct_langs; ?></b> <i>of</i> <b id="ct_wp_lang_max">—</b></span>
                    </div>
                    <?php endif; ?>
                    <div class="ct-wp-status__metric ct-wp-status__metric--words">
                        <span class="k"><?php echo esc_html(__('Words a month', 'conveythis-translate')); ?></span>
                        <span class="v"><b id="ct_wp_words">—</b></span>
                    </div>
                    <div class="ct-wp-status__metric ct-wp-status__metric--views">
                        <span class="k"><?php echo esc_html(__('Page views', 'conveythis-translate')); ?></span>
                        <span class="v"><b id="ct_wp_views">—</b></span>
                    </div>
                </div>

                <div id="settings_content">

                <?php require_once(CONVEY_PLUGIN_ROOT_PATH . 'app/views/layout/menu.php'); ?>

                <div class="row col-md-12">
                    <div class="col-md-8 tab-content" id="pills-tabContent">
                        <?php
                        require_once(CONVEY_PLUGIN_ROOT_PATH . 'app/views/page/main-configuration.php');
                        require_once(CONVEY_PLUGIN_ROOT_PATH . 'app/views/page/general-settings.php');
                        require_once(CONVEY_PLUGIN_ROOT_PATH . 'app/views/page/widget-style.php');
                        require_once(CONVEY_PLUGIN_ROOT_PATH . 'app/views/page/block-pages.php');
                        require_once(CONVEY_PLUGIN_ROOT_PATH . 'app/views/page/glossary.php');
                        require_once(CONVEY_PLUGIN_ROOT_PATH . 'app/views/page/links.php');
                        require_once(CONVEY_PLUGIN_ROOT_PATH . 'app/views/page/plan.php');
                        require_once(CONVEY_PLUGIN_ROOT_PATH . 'app/views/page/cache.php');
                        ?>
                    </div>
                    <div class="col-md-4 router-widget">
                        <?php
                        require_once CONVEY_PLUGIN_ROOT_PATH . 'app/views/layout/widget.php';
                        ?>
                    </div>
                </div>
                <!--Separator-->
                <div class="line-grey mt-3 mb-3"></div>

                <div class="btn-box d-flex justify-content-start">
                    <!--Submit button-->
                    <input type="button" id="ajax-save-settings" class="btn btn-primary btn-custom autoSave" value="Save settings">
                </div>

                    </div>
                <?php
                // For Some reason it was not working with style.css file... It would load old styles at all times
                ?>
                <style>
                    /* Keep modal from creating a page/modal scrollbar while confetti animates */
                    #congrats-modal.modal {
                        overflow: hidden !important;
                    }

                    #congrats-modal .modal-dialog {
                        margin: 1.75rem auto;
                        max-width: 500px;
                    }

                    #congrats-modal .modal-content {
                        border: none;
                        border-radius: 12px;
                        overflow: hidden;
                        position: relative;
                        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
                        background: white;
                    }

                    #congrats-modal .congrats-confetti {
                        position: absolute;
                        inset: 0;
                        width: auto;
                        height: auto;
                        display: block;
                        overflow: hidden;
                        pointer-events: none;
                        z-index: 1;
                    }

                    #congrats-modal .congrats-confetti .confetti-piece {
                        /* Override global .confetti flex layout; keep pieces clipped inside overlay */
                        position: absolute;
                    }

                    #congrats-modal .modal-header {
                        border: none;
                        position: relative;
                        z-index: 2;
                    }

                    #congrats-modal .modal-body {
                        padding: 1rem 2rem 1rem;
                        position: relative;
                        z-index: 2;
                    }

                    #congrats-modal .modal-footer {
                        border: none;
                        padding: 1rem 2rem 1rem;
                        position: relative;
                        z-index: 2;
                    }

                    #congrats-modal .modal-title {
                        color: #144CAD;
                        font-weight: 700;
                        font-size: 1.75rem;
                        text-align: center;
                        position: relative;
                        z-index: 2;
                    }

                    #congrats-modal .modal-body p {
                        color: rgba(255, 255, 255, 0.95);
                        line-height: 1.6;
                        font-size: 1.05rem;
                    }

                    #congrats-modal .celebration-icon {
                        width: 70px;
                        height: 70px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        background: rgba(20, 76, 173, 0.08);
                        border-radius: 50%;
                    }

                    #congrats-modal .celebration-icon svg {
                        width: 50px;
                        height: 50px;
                        fill: #144CAD;
                    }

                    #congrats-modal .btn-primary {
                        padding: 8px 24px;
                    }

                    #congrats-modal .decorative-circle {
                        position: absolute;
                        border-radius: 50%;
                        background: rgba(20, 76, 173, 0.06);
                        pointer-events: none;
                        /* Static — animated translate was expanding overflow and flickering scrollbars */
                    }

                    #congrats-modal .circle-1 {
                        width: 200px;
                        height: 200px;
                        top: -50px;
                        right: -50px;
                    }

                    #congrats-modal .btn-close {
                        z-index: 1000;
                        cursor: pointer;
                    }

                    #congrats-modal .circle-2 {
                        width: 150px;
                        height: 150px;
                        bottom: -30px;
                        left: -30px;
                    }

                    #congrats-modal.fade .modal-dialog {
                        transform: scale(0.95);
                        opacity: 0;
                        transition: transform 0.25s ease-out, opacity 0.25s ease-out;
                    }

                    #congrats-modal.show .modal-dialog {
                        transform: scale(1);
                        opacity: 1;
                    }
                </style>

                <div class="modal fade" tabindex="-1" id="congrats-modal" role="dialog" aria-hidden="true" data-backdrop="static">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content bg-light py-3">
                            <div class="congrats-confetti confetti" aria-hidden="true">
                                <div class="confetti-piece"></div>
                                <div class="confetti-piece"></div>
                                <div class="confetti-piece"></div>
                                <div class="confetti-piece"></div>
                                <div class="confetti-piece"></div>
                                <div class="confetti-piece"></div>
                                <div class="confetti-piece"></div>
                                <div class="confetti-piece"></div>
                                <div class="confetti-piece"></div>
                                <div class="confetti-piece"></div>
                                <div class="confetti-piece"></div>
                                <div class="confetti-piece"></div>
                                <div class="confetti-piece"></div>
                            </div>
                            <div class="decorative-circle circle-1"></div>
                            <div class="decorative-circle circle-2"></div>

                            <div style="cursor: pointer;" class="btn-close position-absolute top-0 end-0 m-3 " data-dismiss="modal" aria-label="Close" onclick="closeModal()"></div>

                            <div class="modal-header d-flex justify-content-center">
                                <div class="d-flex align-items-center">

                                    <div class="celebration-icon">
                                        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" width="28" height="28">
                                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"></path>
                                        </svg>
                                    </div>

                                </div>
                            </div>
                            <h5 class="modal-title text-center" id="exampleModalLabel">Your website is multilingual now!</h5>

                            <div class="modal-footer d-flex justify-content-center">
                                <p style="color: #0f2942" class="fs-6 lead text-center pb-3">
                                    <b>Visit your webpage</b> to find our widget in the <b>lower right corner</b>. Click on different languages to see it in action!
                                </p><button type="button" id="visitsite" class="btn btn-primary pe-3 ps-3">Visit Site</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <div class="my-5" style="font-size: 14px">
        <a href="https://wordpress.org/support/plugin/conveythis-translate/reviews/#postform" target="_blank"> Share your experience with ConveyThis in a review on WordPress.org </a>
        <br> If you need any help, you can email us at
        <a href="mailto:support@conveythis.com"> support@conveythis.com</a>. You can also check our
        <a href="https://www.conveythis.com/faqs/?utm_source=widget&utm_medium=wordpress" target="_blank">FAQ</a>
    </div>
</div>



<script>
    function closeModal(){
        const modal = document.getElementById('congrats-modal');
        modal.classList.remove('show');
        modal.style.display = 'none';
        modal.setAttribute('aria-hidden', 'true');

        // Remove backdrop
        const backdrop = document.querySelector('.modal-backdrop');
        if (backdrop) {
            backdrop.remove();
        }

        // Remove modal-open class from body
        document.body.classList.remove('modal-open');
        document.body.style.overflow = '';
        document.body.style.paddingRight = '';
        document.documentElement.style.overflow = '';
    }

    document.addEventListener('DOMContentLoaded', function () {
        let targetLanguages = <?php echo json_encode($this->variables->target_languages)?>;
        let is_translated = <?php echo esc_html(get_option('is_translated'))?>;

        if (targetLanguages.length !== 0 && is_translated === 0) {
            const modal = document.getElementById('congrats-modal');

            // Add Bootstrap modal classes
            modal.classList.add('fade');

            setTimeout(function () {
                // Lock page scroll before show — prevents scrollbar flicker from confetti/layout
                const scrollbarWidth = window.innerWidth - document.documentElement.clientWidth;
                document.body.classList.add('modal-open');
                document.body.style.overflow = 'hidden';
                document.documentElement.style.overflow = 'hidden';
                if (scrollbarWidth > 0) {
                    document.body.style.paddingRight = scrollbarWidth + 'px';
                }

                // Show modal
                modal.style.display = 'block';
                modal.classList.add('show');
                modal.setAttribute('aria-hidden', 'false');

                // Add backdrop
                const backdrop = document.createElement('div');
                backdrop.className = 'modal-backdrop fade show';
                document.body.appendChild(backdrop);
            }, 2000);
        }

        // Handle Visit Site button
        const visitSiteBtn = document.getElementById('visitsite');
        if (visitSiteBtn) {
            visitSiteBtn.addEventListener('click', function (e) {
                window.open(<?php echo json_encode(esc_url(home_url()))?>, '_blank');
                closeModal();
            });
        }

        // Handle X button click
        const closeBtn = document.querySelector('.btn-close');
        if (closeBtn) {
            closeBtn.addEventListener('click', function() {
                closeModal();
            });
        }

        // Handle backdrop click (clicking outside modal)
        const modal = document.getElementById('congrats-modal');
        if (modal) {
            modal.addEventListener('click', function(e) {
                if (e.target.classList.contains('modal')) {
                    closeModal();
                }
            });
        }
    });
</script>