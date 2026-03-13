(() => {
    var __webpack_exports__ = {};
    (function($, api, _) {
        "use strict";
        const optionsKey = Bunyad_CZ_Data.settingPrefix;
        const controlPrefix = Bunyad_CZ_Data.controlPrefix;
        $(document).on("input change", "#customize-control-bunyad_home_subscribe_url input", (function() {
            var code = $(this).val(), match = code.match(/action=\"([^\"]+)\"/);
            if (match) {
                $(this).val(match[1]);
            }
        }));
        api("cheerup_theme_options[post_grid_style]", (function(setting) {
            setting.bind((function(value, old) {
                if (value == "grid-b") {
                    api.control(controlPrefix + "post_grid_read_more").setting.set(1);
                }
            }));
        }));
        const syncNavAndTopbar = function() {
            const headerLayout = api(optionsKey + "[header_layout]").get();
            if ([ "nav-below", "nav-below-b", "compact", "simple", "simple-boxed" ].includes(headerLayout)) {
                return;
            }
            const current = api(optionsKey + "[topbar_style]").get();
            api(optionsKey + "[nav_style]").set(current);
        };
        api(optionsKey + "[topbar_style]", (setting => {
            setting.bind(syncNavAndTopbar);
        }));
        api(optionsKey + "[header_layout]", (setting => {
            setting.bind(((value, old) => {
                syncNavAndTopbar();
                if ([ "simple", "simple-boxed", "compact" ].includes(value)) {
                    api(optionsKey + "[nav_style]").set("light");
                }
                if (value === "compact") {
                    api(optionsKey + "[topbar_style]").set("dark");
                }
            }));
        }));
        api(optionsKey + "[read_more_style]", (setting => {
            const affected = [ "css_read_more*" ];
            Bunyad_CZ.presetsNotice.setup(setting, affected, "_n_read_more_style");
        }));
        api(optionsKey + "[header_layout]", (setting => {
            const affected = [ "css_header_*", "css_topbar_*", "css_nav_*", "css_drop_*", "css_logo_*" ];
            Bunyad_CZ.presetsNotice.setup(setting, affected, "_n_header_layout");
        }));
        api(optionsKey + "[sidebar_titles_style]", (setting => {
            const affected = [ "css_sidebar_title_*" ];
            Bunyad_CZ.presetsNotice.setup(setting, affected, "_n_sidebar_titles");
        }));
    })(jQuery, wp.customize, _);
})();