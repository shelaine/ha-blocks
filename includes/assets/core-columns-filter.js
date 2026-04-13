// Register our property at core/columns

wp.hooks.addFilter(
    'blocks.registerBlockType',
    'descartes-blocks/columns-mod', // our custom namespace
    function(settings, name) {
        if (name !== 'core/columns') { // skip other core blocks
            return settings;
        }
        settings.attributes = Object.assign(settings.attributes, {
            switchOnMobile: { // switchOnMobile is our property name
                type: 'boolean',
                default: false
            }
        });
        return settings;
    }
);


// Display the custom ToggleControl for every header; toggle the custom property

wp.hooks.addFilter(

    'editor.BlockEdit',
    'descartes-blocks/columns-mod',
    
    wp.compose.createHigherOrderComponent(function(BlockEdit) {
    
        return function(props) {
        if (props.name !== 'core/columns') { // skip other core blocks
            return wp.element.createElement( BlockEdit, props );
        }
    
        return wp.element.createElement(
        wp.element.Fragment,
        
            {},
            wp.element.createElement( BlockEdit, props ),
            wp.element.createElement(
            wp.blockEditor.InspectorControls,
        
            {},
            wp.element.createElement(
            wp.components.PanelBody,
        
            {},
            wp.element.createElement(
            wp.components.ToggleControl,
        
            {
            
                label: 'Reverse order on Mobile',
                checked: props.attributes.switchOnMobile,
                onChange: ( value ) => {
                    props.setAttributes( { switchOnMobile: value } );
                },
            
            }
    
        )
    
            )
    
            )   
    
    );
    
    };
    
    })
    
    );



// Convert the custom property value into CSS class name on every save

    wp.hooks.addFilter(

        'blocks.getSaveContent.extraProps',
        
        'descartes-blocks/columns-mod',
        
        function(extraProps, blockType, attributes) {
        
        if (blockType.name !== 'core/columns') { // skip other core blocks
        
        return extraProps;
        
        }
        
        if (attributes.switchOnMobile) {
        
        extraProps.className = extraProps.className + ' reverse_columns_mobile';
        
        }
        
        return extraProps;
        
        }
        
        );