// ==========================
// ثبت بلوک در وردپرس
// ==========================

// وارد کردن توابع لازم از پکیج های وردپرس
import { registerBlockType } from '@wordpress/blocks';
import edit from './edit';
import save from './save';

// ثبت بلوک بر اساس block.json
import metadata from './block.json';

registerBlockType(metadata.name, {
    ...metadata,
    edit,
    save,
});
