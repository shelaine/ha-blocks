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

        <div {...blockProps}>
        
        <form id="search-form-page" className="search-form" role="search" method="get" action="">

            <label className="wp-block-search__label screen-reader-text" htmlFor="wp-block-search__input-1">
                Search for
            </label>
            
            <input type="search" className="search-field" placeholder="Search Our Products" value="" name="s" />
            <button type="submit" aria-label="submit search" className="search-submit">
                <svg id="search-icon" viewBox="0 0 24 24" width="24" height="24">
                    <path d="M13 5c-3.3 0-6 2.7-6 6 0 1.4.5 2.7 1.3 3.7l-3.8 3.8 1.1 1.1 3.8-3.8c1 .8 2.3 1.3 3.7 1.3 3.3 0 6-2.7 6-6S16.3 5 13 5zm0 10.5c-2.5 0-4.5-2-4.5-4.5s2-4.5 4.5-4.5 4.5 2 4.5 4.5-2 4.5-4.5 4.5z"></path>
                </svg>
            </button>

        </form>


        </div>


      
         
         
        )

    },

    save() {
        return null;
    },
});
