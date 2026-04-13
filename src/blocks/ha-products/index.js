import { registerBlockType } from '@wordpress/blocks';
import {
    useBlockProps,
    InspectorControls,
    PanelColorSettings,
    MediaUpload
} from "@wordpress/block-editor";
import { PanelBody, QueryControls } from "@wordpress/components";
import { __ } from '@wordpress/i18n';
import { useSelect } from "@wordpress/data";
import { RawHTML } from "@wordpress/element"
import block from './block.json';
import "./main.css";


registerBlockType(block.name, {
    edit({ attributes, setAttributes }) {
        const blockProps = useBlockProps()
        
        return (
            <>

            <InspectorControls>

            </InspectorControls> 

            <div {...blockProps}>
                Custom products block here - editor preview coming sooon
            </div>

            </>
        )

    },

    save() {
        return null;
    },
});
