/**
 * @class mw.externalFileLinks
 * @singleton
 */
mw.externalFileLinks = {
};

// $( () => {
    // IIFE this time apparently. Because DOM 100% exists
    $( function () {
        $( document ).on( 'dialogopen', '#wikieditor-toolbar-file-dialog', function () {
            var $dialog = $( this );

            var message = new OO.ui.MessageWidget( {
                type: 'notice',
                inline: true,
                label: new OO.ui.HtmlSnippet( 'Tip: Use <code>https://...</code> for a direct link to images' )
            } );
            
            message.$element.addClass( 'my-custom-class' ); // Add CSS class
            $dialog.prepend( message.$element );            // Insert into the page

        } );
    } () );
// })