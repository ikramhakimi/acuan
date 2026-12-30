<?php

return [
  'title'         => 'File Upload',
  'description'   => 'Field to choose files, with previews and buttons to replace, reorder and remove them.',
  'demo'          => [
    'items' => [
      [
        'label'        => 'Photos',
        'name'         => 'demo_photos',
        'accept'       => 'image/jpeg,image/png,image/webp',
        'max_files'    => 4,
        'max_size'     => 1048576,
        'icon'         => 'image',
        'button_label' => 'Add Photos',
        'empty_label'  => 'Drop photos here, or choose them.',
        'hint'         => 'Up to 4 photos. JPG, PNG or WebP, 1 MB each.',
      ],
    ],
  ],
  'usage'         => [
    'code'  => <<<'CODE'
<?php component('file-upload', [
  'label'     => 'Documents',
  'name'      => 'documents',
  'accept'    => '.pdf,.txt',
  'max_files' => 2,
  'max_size'  => 5 * 1024 * 1024,
  'hint'      => 'Up to 2 files. PDF or TXT, 5 MB each.',
]); ?>
CODE,
    'notes' => [
      'Say the file types, the size and the number of files in the hint, before people choose.',
      'The form needs method post and enctype="multipart/form-data" in its attributes.',
      'The files are sent with the form. Nothing is uploaded before that.',
      'Check the type, size and number again on the server. The checks here are only a help.',
      'With max_files above 1, [] is added to the name, and the server gets the files in the order shown.',
      'Use shrink_to for photos from a phone. A large photo becomes a smaller JPG, or keeps its type if accept has no JPG.',
      'Without JavaScript the browser shows its own file field, without previews.',
      'For a plain file field without a preview, use input with type file.',
    ],
  ],
  'anatomy'       => [
    'root'  => ['file-upload', 'A field with a file input.'],
    'parts' => [
      ['control', 'Native <input type="file">, hidden from view. It holds the chosen files.'],
      ['choose', 'Label that looks like a button and opens the file picker.'],
      ['row', 'For one file: thumbnail, name, size, Replace and Remove.'],
      ['panel', 'For more files: the place to drop or add them. It makes way for the cards.'],
      ['cards', 'One card per file, with buttons to move and remove it.'],
      ['problem', 'Says which file was refused, and why.'],
      ['hint, error', 'Below the control, as in every field.'],
    ],
  ],
  'accessibility' => [
    'Tab goes to the native file input, and the choose button shows the focus. Enter or Space opens the file picker.',
    'Dropping and dragging are extras. The same can be done with the buttons.',
    'Buttons on a card include the file name, such as “Remove: photo.jpg”.',
    'Added, moved and removed files are announced. A refused file is announced as an alert, and the reason also describes the input.',
    'After a file is removed, focus goes to the next file, or back to the input.',
  ],
  'examples'      => [
    [
      'title'       => 'One file',
      'description' => 'The default. The row shows the file and lets people replace or remove it.',
      'items'       => [
        [
          'label'        => 'Photo',
          'name'         => 'upload_photo',
          'accept'       => 'image/jpeg,image/png,image/webp',
          'max_size'     => 1048576,
          'icon'         => 'image',
          'button_label' => 'Choose Photo',
          'empty_label'  => 'No photo chosen',
          'hint'         => 'JPG, PNG or WebP, up to 1 MB.',
        ],
      ],
    ],
    [
      'title'       => 'Current file',
      'description' => 'Pass the saved file in value. When people remove it, the form sends <name>_remove with the value 1, '
        . 'unless they chose a new file.',
      'items'       => [
        [
          'label'    => 'Contract',
          'name'     => 'upload_contract',
          'value'    => ['name' => 'contract-2026.pdf'],
          'accept'   => '.pdf',
          'max_size' => 5242880,
          'hint'     => 'PDF, up to 5 MB.',
        ],
      ],
    ],
    [
      'title'       => 'Documents',
      'description' => 'Files that are not images show an icon.',
      'items'       => [
        [
          'label'        => 'Documents',
          'name'         => 'upload_documents',
          'accept'       => '.pdf,.txt',
          'max_files'    => 2,
          'max_size'     => 5242880,
          'button_label' => 'Add Documents',
          'hint'         => 'Up to 2 files. PDF or TXT, 5 MB each.',
        ],
      ],
    ],
    [
      'title'       => 'Shrink photos',
      'description' => 'The longest side becomes 1600px at most, so a large phone photo is still accepted.',
      'items'       => [
        [
          'label'        => 'Photo of the damage',
          'name'         => 'upload_damage',
          'accept'       => 'image/jpeg,image/png',
          'max_size'     => 1048576,
          'shrink_to'    => 1600,
          'icon'         => 'image',
          'button_label' => 'Choose Photo',
          'empty_label'  => 'No photo chosen',
          'hint'         => 'JPG or PNG. Large photos are made smaller for you.',
        ],
      ],
    ],
    [
      'title'       => 'Error',
      'description' => 'Say what is missing. form shows the same message from data-error.',
      'items'       => [
        [
          'label'      => 'Receipt',
          'name'       => 'upload_receipt',
          'accept'     => '.pdf,.jpg,.jpeg',
          'required'   => true,
          'error'      => 'Choose your receipt.',
          'attributes' => ['data-error' => 'Choose your receipt.'],
        ],
      ],
    ],
    [
      'title'       => 'Disabled',
      'description' => 'Say why in the hint.',
      'items'       => [
        [
          'label'    => 'Receipt',
          'name'     => 'upload_disabled',
          'disabled' => true,
          'hint'     => 'You can add a receipt after the payment.',
        ],
      ],
    ],
  ],
  'related'       => ['input', 'field', 'form', 'gallery'],
  'props'         => [
    ['label', 'string', "''", 'Visible label. Always set one.'],
    ['name', 'string', "''", 'Field name, without [].'],
    ['id', 'string', 'name', 'Unique ID. Set it when a name appears twice on a page.'],
    ['value', 'array', '[]', 'The saved file: name, and src for a thumbnail. For one file only.'],
    ['accept', 'string', "''", 'Accepted types, such as image/jpeg,image/png or .pdf. Empty accepts all.'],
    ['max_files', 'int', '1', 'Most files people can add. Above 1 it shows the panel and cards.'],
    ['max_size', 'int', '0', 'Largest size of one file, in bytes. 0 means no limit.'],
    ['shrink_to', 'int', '0', 'Longest side of an image, in pixels. A larger image becomes a JPG if accept allows it. 0 keeps the original.'],
    ['icon', 'string', "'file-text'", 'Icon shown when there is no preview.'],
    ['button_label', 'string', "''", 'Text of the choose button. Empty shows “Choose File” or “Add Files”.'],
    ['empty_label', 'string', "''", 'Text before a file is chosen. Empty shows “No file chosen”, or says that files can be dropped.'],
    ['hint', 'string', "''", 'Help text below the field.'],
    ['error', 'string', "''", 'Error message. Also sets the invalid state.'],
    ['required', 'bool', 'false', 'Marks the field as required. A saved file counts as chosen.'],
    ['disabled', 'bool', 'false', 'Disables the field.'],
    ['orientation', 'string', "'vertical'", 'vertical, horizontal or responsive. Responsive needs a field group around it.'],
    ['class', 'string', "''", 'Extra layout classes on the wrapper.'],
    ['attributes', 'array', '[]', 'Extra HTML attributes on the input. data-error sets the message form shows.'],
  ],
];
