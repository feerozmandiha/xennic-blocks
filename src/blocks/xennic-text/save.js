// ==========================
// خروجی HTML بلوک در فرانت‌اند
// ==========================

import { useBlockProps, RichText } from '@wordpress/block-editor';

export default function save({ attributes }) {
    const { content } = attributes;

    return (
        <RichText.Content
            { ...useBlockProps.save({ className: 'xennic-text-block' }) }
            tagName="p"
            value={content}
        />
    );
}