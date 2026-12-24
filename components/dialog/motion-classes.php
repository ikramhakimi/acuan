<?php

// Fade and 16px movement shared by every native <dialog>, such as dialog and lightbox. Off with reduced motion.
return class_names(
  'translate-y-4 opacity-0 open:translate-y-0 open:opacity-100 starting:open:translate-y-4 starting:open:opacity-0',
  'transition-[opacity,translate,overlay,display] transition-discrete duration-slow ease-exit open:ease-enter',
  'backdrop:opacity-0 open:backdrop:opacity-100 starting:open:backdrop:opacity-0',
  'backdrop:transition-[opacity,overlay,display] backdrop:transition-discrete backdrop:duration-slow',
  'motion-reduce:transition-none motion-reduce:backdrop:transition-none'
);
