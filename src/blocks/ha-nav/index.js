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
        const { logoImageUrl } = attributes
        const removeimage = () => {
            setAttributes({ logoImageUrl: '' });
        }
        const blockProps = useBlockProps()
        
        return (
            <>
            <InspectorControls>
                <PanelBody title={__('Site Logo', 'decartes-blocks')}>
                    {logoImageUrl ? (
                        <MediaUpload
                            onSelect={(media) => {
                                setAttributes({ logoImageUrl: media.url })
                            }}
                            allowedTypes={['image']}
                            accept={'image/*'}
                            value={logoImageUrl}
                            render= {({open}) =>
                                <>
                                <button className="components-button editor-post-featured-image__toggle" onClick={open}>
                                    <img src={logoImageUrl} className="test" /> 
                                </button>
                                <button type="button" className="components-button is-link is-destructive" onClick={removeimage}>Remove image</button>
                                </>
                            }
                        />
                    ) : (
                        <MediaUpload
                            onSelect={(media) => {
                                setAttributes({ logoImageUrl: media.url })
                            }}
                            allowedTypes={['image']}
                            accept={'image/*'}
                            value={logoImageUrl}
                            render= {({open}) =>
                                <button className="components-button editor-post-featured-image__toggle" onClick={open}>Choose a image</button>
                            }
                        />
                    ) }
                </PanelBody>
            </InspectorControls> 

            <div {...blockProps}>
            
                <div className="header-inner">
                    <div className="ha-menu-left">
                        <nav>
                            <div className="menu-shop-by-container">
                                <ul id="menu-shop-by" className="ha-menu">
                        
                                    <li className="menu-item parent-menu-item"><a href="#">Product</a></li>

                                    <li className="menu-item parent-menu-item"><a href="#">Benefit</a></li>
                    
                                    <li className="menu-item parent-menu-item"><a href="#">After Dark D9</a></li>

                                </ul>
                            </div>              
                        </nav>
                    </div>

                    <div className="ha-menu-logo">

                    {logoImageUrl ? (
                        <a href="#" aria-label="Website logo">
                            <img className="ha-logo" src={logoImageUrl} />
                        </a>
                    ) : (
                        <a href="#" aria-label="Website logo">
                            <img className="ha-logo" src="imgurlhere" />
                        </a>
                    ) }
                    
                    </div>

                    <div className="ha-menu-right">
                        <nav>
                            <ul id="menu-explore" className="ha-menu explore-menu">
                                <li className="menu-item parent-menu-item">
                                    <a href="#">Explore</a>
                                </li>

                                <li className="menu-item parent-menu-item">
                                    <a href="#">My Account</a>
                                </li>

                                <li className="menu-item">
                                    <a href="https://healagain.com/my-account/">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="22.64" height="25.23" viewBox="0 0 22.64 25.23" aria-label="Search">
                                            <path id="Icon_ionic-ios-search" data-name="Icon ionic-ios-search" d="M31.184,29.545l-7.509-7.58a10.7,10.7,0,1,0-1.624,1.645l7.46,7.53a1.156,1.156,0,0,0,1.631.042A1.163,1.163,0,0,0,31.184,29.545ZM15.265,23.7a8.45,8.45,0,1,1,5.977-2.475A8.4,8.4,0,0,1,15.265,23.7Z" transform="translate(-4.5 -4.493)" fill="#134269"></path>
                                        </svg>
                                    </a>
                                </li>
                            </ul>
                        </nav>
                    </div>

                    <div className="ha-menu-toggle">
                        <div className="hamburger"></div>
                    </div>
                </div>

            </div>

            </>
      
         
         
        )

    },

    save() {
        return null;
    },
});
