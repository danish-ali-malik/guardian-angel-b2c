import { InnerBlocks } from "@wordpress/block-editor";
import { useBlockProps } from "@wordpress/block-editor";

export default function Save() {
    return (
        <div {...useBlockProps.save()}>
            <InnerBlocks.Content />
        </div>
    );
}
