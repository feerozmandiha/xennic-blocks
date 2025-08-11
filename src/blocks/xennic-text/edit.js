// ==========================
// کامپوننت ویرایش بلوک
// ==========================

import { __ } from '@wordpress/i18n'; // برای ترجمه متون
import { useBlockProps, RichText } from '@wordpress/block-editor';

export default function Edit({ attributes, setAttributes }) {
    // گرفتن مقادیر attributes
    const { content } = attributes;

    // props عمومی برای المان بلوک
    const blockProps = useBlockProps({
        className: 'xennic-text-block',
    });

    return (
        <RichText
            { ...blockProps }
            tagName="p"
            value={content}
            onChange={(value) => setAttributes({ content: value })}
            placeholder={ __('Write your text...', 'xennic-blocks') }
        />
    );
}