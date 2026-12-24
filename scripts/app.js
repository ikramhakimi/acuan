import { init_alerts } from "../components/alert/alert.js";
import { init_buttons } from "../components/button/button.js";
import { init_code_blocks } from "../components/code-block/code-block.js";
import { init_dialogs } from "../components/dialog/dialog.js";
import { init_forms } from "../components/form/form.js";
import { init_menus } from "../components/menu/menu.js";
import { init_sliders } from "../components/slider/slider.js";
import { init_tabs } from "../components/tabs/tabs.js";

// Order matters: forms before buttons, so an invalid form does not start loading, and menus before dialogs.
init_alerts();
init_forms();
init_buttons();
init_menus();
init_dialogs();
init_tabs();
init_code_blocks();
init_sliders();
