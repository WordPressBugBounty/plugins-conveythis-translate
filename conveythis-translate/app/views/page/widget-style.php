<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<div class="tab-pane fade" id="v-pills-widget" role="tabpanel" aria-labelledby="widget-style-tab">

    <div class="title">Widget style</div>

    <div class="form-group">
        <div class="subtitle">Widget style (Optional)</div>
        <div class="ui fluid search selection dropdown widget-trigger">
            <input type="hidden" name="style_widget" value="<?php echo esc_html($this->variables->style_widget); ?>">
            <i class="dropdown icon"></i>
            <div class="default text"><?php echo esc_html(__('Select widget style', 'conveythis-translate')); ?></div>
            <div class="menu" id="style_widget_list">
                <!-- <div class="item" data-value="">No value</div> -->
                <?php foreach ($this->getWidgetStyles() as $styleCode => $styleName): ?>
                    <div class="item" data-value="<?php echo esc_attr($styleCode); ?>">
                        <?php echo esc_html($styleName, 'conveythis-translate'); ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php /* Read by the CDN preview (Preview.js): draw the Popup layout as popup v2, which carries themes. Not saved.
                 Kept OUTSIDE .widget-trigger: that dropdown writes its value into every hidden input inside it. */ ?>
        <input type="hidden" name="popup_v2" value="1">
    </div>

    <div class="form-group ct-wp-theme-group">
        <div class="subtitle"><?php echo esc_html__('Switcher theme', 'conveythis-translate'); ?> <span class="ct-wp-new-badge"><?php echo esc_html__('New', 'conveythis-translate'); ?></span></div>
        <label for=""><?php echo esc_html__('Give the Dropdown or Popup switcher a ready-made look, or keep Classic. Pick one to see it in the preview.', 'conveythis-translate'); ?></label>
        <?php
        $conveythis_theme_current = $this->variables->style_theme ?: 'classic';
        $conveythis_theme_classic = array(
            'label' => __('Classic', 'conveythis-translate'),
            'desc'  => __('The switcher as it has always looked, with the colours and corners you set below.', 'conveythis-translate'),
        );
        $conveythis_themes_new = array(
            'glass'  => array(
                'label' => __('Glass', 'conveythis-translate'),
                'desc'  => __('A frosted, see-through switcher with round flags. Made for photo headers and dark pages. On a light background it switches to dark text.', 'conveythis-translate'),
            ),
            'bubble' => array(
                'label' => __('Bubble', 'conveythis-translate'),
                'desc'  => __('A small round button. The other languages pop up above it as round chips. Best when the switcher sits at the bottom of the page.', 'conveythis-translate'),
            ),
            'neon'   => array(
                'label' => __('Neon', 'conveythis-translate'),
                'desc'  => __('Glowing pink and cyan outlines with a lit dot instead of flags. Made for dark, bold sites. It brings its own dark background.', 'conveythis-translate'),
            ),
            'auto'   => array(
                'label' => __('Auto', 'conveythis-translate'),
                'desc'  => __('A clean card that turns dark on dark pages and stays light everywhere else. A safe choice if you are not sure.', 'conveythis-translate'),
            ),
        );
        ?>
        <div class="ct-wp-theme-options">
            <div class="form-check ct-wp-theme-option" title="<?php echo esc_attr($conveythis_theme_classic['desc']); ?>">
                <input type="radio" class="form-check-input" name="style_theme" id="style_theme_classic" value="classic" <?php checked($conveythis_theme_current, 'classic'); ?>>
                <label for="style_theme_classic">
                    <span class="ct-wp-theme-name"><?php echo esc_html($conveythis_theme_classic['label']); ?></span>
                    <span class="ct-wp-theme-desc"><?php echo esc_html($conveythis_theme_classic['desc']); ?></span>
                </label>
            </div>
            <div class="ct-wp-theme-heading"><?php echo esc_html__('New themes', 'conveythis-translate'); ?></div>
            <?php foreach ($conveythis_themes_new as $conveythis_theme_value => $conveythis_theme): ?>
                <div class="form-check ct-wp-theme-option" title="<?php echo esc_attr($conveythis_theme['desc']); ?>">
                    <input type="radio" class="form-check-input" name="style_theme" id="style_theme_<?php echo esc_attr($conveythis_theme_value); ?>" value="<?php echo esc_attr($conveythis_theme_value); ?>" <?php checked($conveythis_theme_current, $conveythis_theme_value); ?>>
                    <label for="style_theme_<?php echo esc_attr($conveythis_theme_value); ?>">
                        <span class="ct-wp-theme-name"><?php echo esc_html($conveythis_theme['label']); ?> <span class="ct-wp-new-badge"><?php echo esc_html__('New', 'conveythis-translate'); ?></span></span>
                        <span class="ct-wp-theme-desc"><?php echo esc_html($conveythis_theme['desc']); ?></span>
                    </label>
                </div>
            <?php endforeach; ?>
        </div>
        <p class="ct-wp-theme-note" style="display: none;"><?php echo esc_html__("This theme sets the switcher's colours and corners and works with the Dropdown and Popup styles. Your own colours and the other widget styles come back when you choose Classic.", 'conveythis-translate'); ?></p>
    </div>

    <div class="form-group">
        <div class="subtitle">Picture</div>
        <label for="">Select the display style for flags</label>
        <div class="radio-block">
            <div class="form-check">
                <input type="radio" class="form-check-input me-2" name="style_flag" id="rect" value="rect" <?php echo  $this->variables->style_flag == 'rect' ? 'checked' : '' ?>>
                <label for="rect">Rectangle</label></div>
            <div class="form-check">
                <input type="radio" class="form-check-input me-2" name="style_flag" id="sqr" value="sqr" <?php echo  $this->variables->style_flag == 'sqr' ? 'checked' : '' ?> >
                <label for="sqr">Square</label></div>
            <div class="form-check">
                <input type="radio" class="form-check-input me-2" name="style_flag" id="cir" value="cir" <?php echo  $this->variables->style_flag == 'cir' ? 'checked' : '' ?>>
                <label for="cir">Circle</label></div>
            <div class="form-check">
                <input type="radio" class="form-check-input me-2" name="style_flag" id="without-flag" value="without-flag" <?php echo  $this->variables->style_flag == 'without-flag' ? 'checked' : '' ?>>
                <label for="without-flag">Without</label></div>
        </div>
    </div>

    <div class="form-group">
        <div class="subtitle">Text</div>
        <label for="">Display the text name of the language</label>
        <div class="radio-block" style="flex-direction: column; gap: 20px">
            <div class="form-check">
                <input type="radio" class="form-check-input me-2" name="style_text" id="full-text" value="full-text" <?php echo  $this->variables->style_text == 'full-text' ? 'checked' : '' ?> >
                <label for="full-text">Full text, in English (e.g., Spanish)</label></div>
            <div class="form-check">
                <input type="radio" class="form-check-input me-2" name="style_text" id="full-text-native" value="full-text-native" <?php echo  $this->variables->style_text == 'full-text-native' ? 'checked' : '' ?> >
                <label for="full-text-native">Full text, in native language (e.g., Español)</label></div>
            <div class="form-check">
                <input type="radio" class="form-check-input me-2" name="style_text" id="short-text" value="short-text" <?php echo  $this->variables->style_text == 'short-text' ? 'checked' : '' ?> >
                <label for="short-text">Short text (e.g., SPA)</label></div>
            <div class="form-check">
                <input type="radio" class="form-check-input me-2" name="style_text" id="without-text" value="without-text" <?php echo  $this->variables->style_text == 'without-text' ? 'checked' : '' ?> >
                <label for="without-text">Without text</label></div>
        </div>
    </div>

    <div class="notify" style="display: none; color: red;">
        <p>You must select at least one option: either leave a text or check the flag.</p>
    </div>

    <div class="form-group">
        <div class="subtitle">Change flag</div>
        <label>By default all the languages have their flags in accordance with ISO standards. If you want to change the flag for one or several languages here you can customize this.</label>
        <div id="flag-style_wrapper" class="w-100">
            <div class="style-language w-100 position-relative cloned">
                <button class="conveythis-delete-page"></button>
                <div class="row w-100">
                    <div class="col-md-6">
                        <div class="ui fluid search selection dropdown change_language">
                            <input type="hidden" name="style_change_language[]" value="">
                            <i class="dropdown icon"></i>
                            <div class="default text"><?php echo  esc_html(__( 'Select language', 'conveythis-translate' )); ?></div>
                            <div class="menu">

                                <?php foreach( $this->variables->matchingLanguages as $id => $language ): ?>

                                    <div class="item" data-value="<?php echo  esc_attr($id); ?>">
                                        <?php echo esc_html( $language['title_en'], 'conveythis-translate' ); ?>
                                    </div>

                                <?php endforeach; ?>

                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="ui fluid search selection dropdown change_flag">
                            <input type="hidden" name="style_change_flag[]" value="">
                            <i class="dropdown icon"></i>
                            <div class="default text"><?php echo  esc_html(__( 'Select Flag', 'conveythis-translate' )); ?></div>
                            <div class="menu">

                                <?php foreach( $this->variables->flags as $flag ): ?>

                                    <div class="item" data-value="<?php echo  esc_attr( $flag['code'] ); ?>">
                                        <div class="ui image" style="height: 28px; width: 30px; background-position: 50% 50%; background-size: contain; background-repeat: no-repeat; background-image: url('//cdn.conveythis.com/images/flags/svg/<?php echo  esc_attr($flag['code']); ?>.svg')"></div>
                                        <?php echo esc_html( $flag['title'], 'conveythis-translate' ); ?>
                                    </div>

                                <?php endforeach; ?>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php
            $i = 0;
            while( $i < (count($this->variables->style_change_language)) ): ?>
                <?php if($this->variables->style_change_language[$i] > 0): ?>
                    <div class="style-language w-100 position-relative">
                        <button class="conveythis-delete-page"></button>
                        <div class="row w-100">
                            <div class="col-md-6">
                                <div class="ui fluid search selection dropdown change_language">
                                    <input type="hidden" name="style_change_language[]" value="<?php echo  (!empty($this->variables->style_change_language[$i])) ? esc_attr($this->variables->style_change_language[$i]): "" ; ?>">
                                    <i class="dropdown icon"></i>
                                    <div class="default text"><?php echo esc_html(__( 'Select language', 'conveythis-translate' )); ?></div>
                                    <div class="menu">

                                        <?php foreach( $this->variables->matchingLanguages as $id => $language ): ?>

                                            <div class="item" data-value="<?php echo  esc_attr($id); ?>">
                                                <?php echo esc_html( $language['title_en'], 'conveythis-translate' ); ?>
                                            </div>

                                        <?php endforeach; ?>

                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="ui fluid search selection dropdown change_flag">
                                    <input type="hidden" name="style_change_flag[]" value="<?php echo  (!empty($this->variables->style_change_flag[$i])) ? esc_attr($this->variables->style_change_flag[$i]) : ""; ?>">
                                    <i class="dropdown icon"></i>
                                    <div class="default text"><?php echo  esc_html(__( 'Select Flag', 'conveythis-translate' )); ?></div>
                                    <div class="menu">
                                        <?php $languageId = $this->variables->style_change_language[$i];?>
                                        <?php $flagsArr = $this->variables->flags;?>

                                        <?php foreach( $this->variables->matchingLanguageToFlag[$languageId] as $id ): ?>

                                            <div class="item" data-value="<?php echo  esc_attr( $flagsArr[$id]['code'] ); ?>">
                                                <div class="ui image" style="height: 28px; width: 30px; background-position: 50% 50%; background-size: contain; background-repeat: no-repeat; background-image: url('//cdn.conveythis.com/images/flags/svg/<?php echo  esc_attr($flagsArr[$id]['code']); ?>.svg')"></div>
                                                <?php echo esc_html( $flagsArr[$id]['title'], 'conveythis-translate' ); ?>
                                            </div>

                                        <?php endforeach; ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                <?php $i++;?>
            <?php endwhile; ?>
        </div>
        <button class="btn btn-primary btn-sm" type="button" id="add_flag_style">Add more rules</button>
    </div>

    <div class="form-group ct-wp-colour-group">
        <div class="subtitle">Color Style</div>
        <div class="row w-100 ct-wp-color-grid">
            <div class="col-md-6">
                <label>Background color of widget</label>
                <div class="d-flex">
                    <input type="color" class="form-control form-control-color me-2" id="style_background_color" name="style_background_color" value="<?php echo  esc_attr($this->variables->style_background_color) ?>" data-default="#ffffff">
                    <output class="ct-wp-color-hex" for="style_background_color"><?php echo esc_html(strtoupper((string) $this->variables->style_background_color)) ?></output>
                    <button class="btn-default-color" type="button">Set default</button>
                </div>
            </div>
            <div class="col-md-6">
                <label>Background color of widget on hover</label>
                <div class="d-flex">
                    <input type="color" class="form-control form-control-color me-2" id="style_hover_color" name="style_hover_color" value="<?php echo  esc_attr($this->variables->style_hover_color) ?>"
                            data-default="#f6f6f6">
                    <output class="ct-wp-color-hex" for="style_hover_color"><?php echo esc_html(strtoupper((string) $this->variables->style_hover_color)) ?></output>
                    <button class="btn-default-color" type="button">Set default</button>
                </div>
            </div>
        </div>
        <div class="row w-100 ct-wp-color-grid">
            <div class="col-md-6">
                <label>Border color of widget</label>
                <div class="d-flex">
                    <input type="color" class="form-control form-control-color me-2" id="style_border_color" name="style_border_color" value="<?php echo  esc_attr($this->variables->style_border_color) ?>"  data-default="#e0e0e0">
                    <output class="ct-wp-color-hex" for="style_border_color"><?php echo esc_html(strtoupper((string) $this->variables->style_border_color)) ?></output>
                    <button class="btn-default-color" type="button">Set default</button>
                </div>
            </div>
            <div class="col-md-6">
                <label>Text color of widget</label>
                <div class="d-flex">
                    <input type="color" class="form-control form-control-color me-2" id="style_text_color" name="style_text_color" value="<?php echo  esc_attr($this->variables->style_text_color) ?>" data-default="#000000">
                    <output class="ct-wp-color-hex" for="style_text_color"><?php echo esc_html(strtoupper((string) $this->variables->style_text_color)) ?></output>
                    <button class="btn-default-color" type="button">Set default</button>
                </div>
            </div>
        </div>
    </div>

    <div class="form-group">
        <div class="subtitle">Hide ConveyThis logo</div>
        <label class="hide-paid" for="">This feature is not available on Free plan. If you want to use this feature, please <a href="https://app.conveythis.com/dashboard/pricing/?utm_source=widget&utm_medium=wordpress" target="_blank" class="grey">upgrade your plan</a>.</label>
        <div class="radio-block">
            <div class="form-check paid-function">
                <input type="radio" class="form-check-input me-2" id="hide_conveythis_logo_yes" name="hide_conveythis_logo" value="1" <?php echo $this->variables->hide_conveythis_logo == 1 ? 'checked' : ''?>>
                <label for="hide_conveythis_logo_yes">Yes</label></div>
            <div class="form-check">
                <input type="radio" class="form-check-input me-2" id="hide_conveythis_logo_no" name="hide_conveythis_logo" value="0" <?php echo $this->variables->hide_conveythis_logo == 0 ? 'checked' : ''?>>
                <label for="hide_conveythis_logo_no">No</label></div>
        </div>
    </div>

    <div class="form-group ct-wp-corner-group">
        <div class="subtitle">Corner type</div>
        <div class="radio-block">
            <div class="form-check">
                <input type="radio" class="form-check-input me-2" name="style_corner_type" id="cir2" value="cir" <?php echo  $this->variables->style_corner_type == 'cir' ? 'checked' : '' ?> >
                <label for="cir2">Circle</label></div>
            <div class="form-check">
                <input type="radio" class="form-check-input me-2" name="style_corner_type" id="rect2" value="rect" <?php echo  $this->variables->style_corner_type == 'rect' ? 'checked' : '' ?>>
                <label for="rect2">Rectangle</label></div>
        </div>
    </div>

    <div class="form-group">
        <div class="subtitle">Position type</div>
        <div class="radio-block">
            <div class="form-check">
                <input type="radio" class="form-check-input me-2" name="style_position_type" id="fixed" value="fixed" <?php echo  $this->variables->style_position_type == 'fixed' ? 'checked' : '' ?>>
                <label for="fixed">Fixed</label></div>
            <div class="form-check">
                <input type="radio" class="form-check-input me-2" name="style_position_type" id="custom" value="custom" <?php echo  $this->variables->style_position_type == 'custom' ? 'checked' : '' ?>>
                <label for="custom">Custom</label>
            </div>
        </div>
    </div>
    <div id="position-custom" <?php echo $this->variables->style_position_type == 'fixed' ? 'style="display:none;"' : '' ?> >
        <div class="form-group">
            <div class="subtitle"> <?php echo esc_html(__( 'Enter id of element, where button will be placed', 'conveythis-translate' )); ?></div>
            <label><?php echo  esc_html(__( '* If id of element will not be found on the page, default position will be used', 'conveythis-translate' ));?></label>
            <div class="ui input">
                <input type="text" name="style_selector_id" class="w-100" placeholder="Enter id" value="<?php echo esc_attr($this->variables->style_selector_id);?>">
            </div>
        </div>
        <div class="form-group">
            <div class="subtitle"> <?php echo esc_html(__( 'Select dropdown menu direction', 'conveythis-translate' )); ?></div>
            <div class="radio-block">
                <div class="form-check">
                    <input type="radio" class="form-check-input me-2" name="style_position_vertical_custom" id="bottom" value="bottom" <?php echo  $this->variables->style_position_vertical_custom == 'bottom' ? 'checked' : '' ?>>
                    <label for="top">Bottom</label></div>
                <div class="form-check">
                    <input type="radio" class="form-check-input me-2" name="style_position_vertical_custom" id="top" value="top" <?php echo  $this->variables->style_position_vertical_custom == 'top' ? 'checked' : '' ?>>
                    <label for="bottom">Top</label></div>
            </div>
        </div>

    </div>

    <div class="form-group">
        <div class="subtitle">Vertical location of the language selection button on the site</div>
        <div class="radio-block">
            <div class="form-check">
                <input type="radio" class="form-check-input me-2" name="style_position_vertical" id="top" value="top" <?php echo  $this->variables->style_position_vertical == 'top' ? 'checked' : '' ?>>
                <label for="top">Top</label></div>
            <div class="form-check">
                <input type="radio" class="form-check-input me-2" name="style_position_vertical" id="bottom" value="bottom" <?php echo  $this->variables->style_position_vertical == 'bottom' ? 'checked' : '' ?>>
                <label for="bottom">Bottom</label></div>
        </div>
    </div>

    <div class="form-group">
        <div class="subtitle">Horizontal location of the language selection button on the site</div>
        <div class="radio-block">
            <div class="form-check">
                <input type="radio" class="form-check-input me-2" name="style_position_horizontal" id="left" value="left" <?php echo  $this->variables->style_position_horizontal == 'left' ? 'checked' : '' ?>>
                <label for="left">Left</label></div>
            <div class="form-check">
                <input type="radio" class="form-check-input me-2" name="style_position_horizontal" id="right" value="right" <?php echo  $this->variables->style_position_horizontal == 'right' ? 'checked' : '' ?>>
                <label for="right">Right</label></div>
        </div>
    </div>

    <div class="form-group">
        <div class="subtitle">Indenting</div>
        <label>Vertical spacing from the top or bottom of the browser</label>
        <div class="d-flex align-items-center w-100">
            <div>
                <input type="hidden" name="style_indenting_vertical" value="<?php echo esc_attr($this->variables->style_indenting_vertical); ?>">
                <span id="display-style-indenting-vertical"><?php echo esc_attr($this->variables->style_indenting_vertical); ?></span>px
            </div>
            <div class="ui grey slider" id="range-style-indenting-vertical">
                <div class="inner">
                    <div class="track" style="height: 4px;"></div>
                    <div class="track-fill" style="height: 4px;"></div>
                    <div class="thumb"></div>
                </div>
            </div>
        </div>
        <label>Horizontal spacing from the left or right of the browser</label>
        <div class="d-flex align-items-center w-100">
            <div>
                <input type="hidden" name="style_indenting_horizontal" value="<?php echo esc_attr($this->variables->style_indenting_horizontal); ?>">
                <span id="display-style-indenting-horizontal"><?php echo esc_attr($this->variables->style_indenting_horizontal); ?></span>px
            </div>
            <div class="ui grey slider" id="range-style-indenting-horizontal">
                <div class="inner">
                    <div class="track" style="height: 4px;"></div>
                    <div class="track-fill" style="height: 4px;"></div>
                    <div class="thumb"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="form-group">
            <div class="subtitle">Custom CSS</div>
            <div class="d-flex align-items-center w-100">
                <div class="flex-grow-1">
                    <input type="hidden" name="custom_css_json" id="custom_css_json" value="<?php echo esc_attr((string) $this->variables->custom_css_json); ?>">
                    <textarea id="custom_css" class="form-control font-monospace" rows="3"></textarea>
                    <button id="check-css" type="button" class="btn btn-primary btn-sm mt-2">Check CSS</button>
                    <div id="feedback" class="mt-2 font-weight-bold"></div>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="d-flex flex-column gap-1 fs-13">
                <div><code>#conveythis-wrapper</code> – Wrapper of the entire widget; adds a border around it.</div>
                <div><code>.conveythis-widget-main</code> – Controls layout and background of the widget.</div>
                <div><code>.conveythis-widget-languages</code> – List of all languages except the current one.</div>
                <div><code>.conveythis-widget-language</code> – Each language item (flag + icon).</div>
                <div><code>.conveythis-widget-current-language-wrapper</code> – Parent of current language block.</div>
                <div><code>.conveythis-language-arrow</code> – SVG arrow that rotates 90 degrees.</div>
            </div>
        </div>
    </div>
</div>

<script>
    function isCssSyntaxValid(cssText) {
        const cleaned = cssText.replace(/\/\*[\s\S]*?\*\//g, '');

        const openBraces = (cleaned.match(/{/g) || []).length;
        const closeBraces = (cleaned.match(/}/g) || []).length;
        if (openBraces !== closeBraces) return false;

        const blocks = cleaned.match(/[^{}]+\{[^{}]*\}/g);
        if (!blocks) return true;

        for (const block of blocks) {
            const parts = block.split(/\s*\{\s*/);
            if (parts.length !== 2) return false;

            const selector = parts[0].trim();
            const rulesRaw = parts[1].replace(/\}\s*$/, '').trim();

            if (!selector || !rulesRaw) return false;
            if (!/^[.#:\[\]a-zA-Z][\w\-.:#\[\] >+~=]*$/.test(selector)) return false;

            const declarations = rulesRaw.split(';').filter(Boolean);
            for (const decl of declarations) {
                const colonIndex = decl.indexOf(':');
                if (colonIndex === -1) return false;

                const prop = decl.slice(0, colonIndex).trim();
                const val = decl.slice(colonIndex + 1).trim();

                if (!prop || !val) return false;
                if (!/^[a-zA-Z\-]+$/.test(prop)) return false;
                if (!val) return false;
            }

            const style = document.createElement('style');
            style.textContent = `${selector} { ${rulesRaw} }`;
            document.head.appendChild(style);

            try {
                void style.sheet.cssRules;
            } catch {
                style.remove();
                return false;
            }

            style.remove();
        }

        return true;
    }

    function cssToSafeJson(cssText) {
        const result = {};

        cssText = cssText.replace(/\/\*[\s\S]*?\*\//g, '');

        const blocks = cssText.match(/[^{}]+\{[^{}]*\}/g);
        if (!blocks) {
            return result;
        }

        blocks.forEach(block => {
            const [selectorsRaw, rulesRaw] = block.split(/\s*\{\s*/);
            if (!selectorsRaw || !rulesRaw) return;

            const rules = rulesRaw.replace(/\}\s*$/, '').trim();
            const selectors = selectorsRaw.split(',').map(s => s.trim());

            const forbiddenPatterns = [
                { pattern: /expression\s*\(/i, reason: 'expression() not allowed' },
                { pattern: /url\s*\(\s*['"]?\s*javascript:/i, reason: 'javascript: in url() not allowed' },
                { pattern: /url\s*\(\s*['"]?\s*data:/i, reason: 'data: in url() not allowed' },
                { pattern: /@import/i, reason: '@import is not allowed' },
                { pattern: /<\/?script/i, reason: 'script tag is not allowed' },
            ];

            const found = forbiddenPatterns.find(f => f.pattern.test(rules));
            if (found) {
                console.warn(`Blocked CSS for selector(s): "${selectorsRaw.trim()}". Reason: ${found.reason}`);
                return;
            }

            selectors.forEach(selector => {
                if (selector && rules) {
                    result[selector] = rules;
                }
            });
        });

        return result;
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.color-picker-group').forEach(group => {
            const colorInput = group.querySelector('input[type="color"]');
            const hexInput = group.querySelector('input[type="text"]');

            colorInput.addEventListener('input', function () {
                hexInput.value = colorInput.value.toUpperCase();
            });
        });

        var css_editor = wp.CodeMirror.fromTextArea(document.getElementById("custom_css"), {
            lineNumbers: true,
            mode: "css",
            lineWrapping: true,
            styleActiveLine: true,
            indentUnit: 4,
            tabSize: 4,
            placeholder: "#conveythis-wrapper {\n  margin-bottom: 20px;\n}"
        });
        css_editor.getWrapperElement().id = "custom_css_editor_wrapper";
        css_editor.refresh();
        css_editor.focus();
        css_editor.setValue(<?php echo json_encode($this->stringJsonToCSS($this->variables->custom_css_json)); ?>);
        css_editor.getWrapperElement().classList.add('CodeMirror-focused');


        document.getElementById("check-css").addEventListener("click", function () {
            const cssText = css_editor.getValue();
            const feedback = document.getElementById("feedback");
            const custom_css_json = document.getElementById("custom_css_json");

            if (cssText.trim() !== "" && !isCssSyntaxValid(cssText)) {
                feedback.textContent = "❌ CSS has syntax errors";
                feedback.style.color = "red";
            } else {
                const cssReady = cssToSafeJson(cssText);
                if (Object.keys(cssReady).length > 0 || cssText.trim() === "") {
                    feedback.textContent = "✅ CSS is valid";
                    feedback.style.color = "green";
                    const cssReadyStr = JSON.stringify(cssReady);
                    if (cssReadyStr !== custom_css_json.value) {
                        custom_css_json.value = cssReadyStr;
                        conveythisSettings.view();
                    }
                } else {
                    alert("⚠️ Looks like your CSS is in the wrong format");
                }
            }
        });
    });
</script>
