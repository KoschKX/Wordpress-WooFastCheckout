wfcovars = flushcacheScript;

jQuery(document).ready(function() {
	jQuery.ajax({
	    type:       'POST',
	    url:        wfcovars.pluginsUrl+"php/flush_cache.php",
	    data: 		{ order_id: wfcovars.order_id},
	    success:    function( result ) {
	        console.log(result);
	    },
	    error:  function( responseText, textStatus, errorThrown ) {
	    }
    });
});
