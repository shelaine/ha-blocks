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
        const { copyright } = attributes
        const blockProps = useBlockProps()
        
        return (
            <>
            <InspectorControls>
                <PanelBody title={__('Site Logo', 'decartes-blocks')}>
               
                </PanelBody>
            </InspectorControls> 

            <div {...blockProps}>
            
                <div>
                    menu here
                </div>

                <div>
                    copyright here
                </div>

                <div>statements here</div>

            </div>

            </>
      
         
         
        )

    },

    save() {
        return null;
    },
});
