import { registerBlockType } from '@wordpress/blocks'
import { 
    useBlockProps, InspectorControls, InnerBlocks, MediaUpload, MediaUploadCheck
} from '@wordpress/block-editor'
import {
    PanelBody
} from '@wordpress/components'
import { __ } from '@wordpress/i18n'
import block from './block.json'
import './main.css'

registerBlockType(block.name, {
    edit({ attributes, setAttributes }) {
        const { imageUrl } = attributes
        const removeimage = () => {
            setAttributes({ imageUrl: '' });
        }
        const blockProps = useBlockProps()

        return (
        <>
            <InspectorControls>
                <PanelBody title={__('Background Image', 'decartes-blocks')}>
                    {imageUrl ? (
                        <MediaUpload
                            onSelect={(media) => {
                                setAttributes({ imageUrl: media.url })
                            }}
                            allowedTypes={['image']}
                            accept={'image/*'}
                            value={imageUrl}
                            render= {({open}) =>
                                <>
                                <button class="components-button editor-post-featured-image__toggle" onClick={open}>
                                    <img src={imageUrl} class="test" /> 
                                </button>
                                <button type="button" class="components-button is-link is-destructive" onClick={removeimage}>Remove image</button>
                                </>
                            }
                        />
                    ) : (
                        <MediaUpload
                            onSelect={(media) => {
                                setAttributes({ imageUrl: media.url })
                            }}
                            allowedTypes={['image']}
                            accept={'image/*'}
                            value={imageUrl}
                            render= {({open}) =>
                                <button class="components-button editor-post-featured-image__toggle" onClick={open}>Choose a image</button>
                            }
                        />
                    ) }
                </PanelBody>
            </InspectorControls> 
            <div {...blockProps}>


             
                <div className="hero-section-content" style={{backgroundImage: `url(${imageUrl})`}}>
                    <div className="hero-content-group">

                    <InnerBlocks
                        orientation="vertical"
                        allowedBlocks={[
                            'core/heading',
                            'core/paragraph',
                            'core/buttons',
                            'core/group'
                        ]}
                        template={[
                           
                                [ 'core/heading', { textAlign: 'left', placeholder: 'Add Hero Title', level: '1' } ],
                                [ 'core/buttons', { supports: { justify: 'left' } }  ]
                      
                        ]}
                    />
                    </div>
                </div>

            </div>
         </>
        )
    },

	save( { attributes } ) {
        const { imageUrl } = attributes
        const blockProps = useBlockProps.save()

        return (
            <div {...blockProps}>
                <div className="hero-section-content" style={{backgroundImage: `url(${imageUrl})`}}>
                    <div className="hero-content-group">
                        <InnerBlocks.Content/>
                    </div>
                    
                </div>
            </div>
        )
	}
});