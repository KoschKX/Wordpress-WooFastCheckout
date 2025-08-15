
jQuery( document ).ready(function() {
  	jQuery('#submit').click(function() {
	  	save();

      	jQuery("#kosch_message").html('');
      	jQuery("#loader").html('Performing. . .');

      	toggleLoading(true);
	});


  	if(typeof jQuery('.woofastcheckout #main').attr('style') !== 'undefined' && jQuery('.woofastcheckout #main').attr('style') !== false){
  		jQuery('.woofastcheckout #main').attr('style',jQuery('.woofastcheckout #main').attr('style').replace('visibility:hidden;',''));
  	}
	jQuery('.woofastcheckout #main').addClass('initialized');
});

function save(){


	var fastcheckout_enabled=jQuery('#woofastcheckout_checkout_enabled').is(':checked');
	var fastcart_enabled=jQuery('#woofastcheckout_cart_enabled').is(':checked');
	var fastcheckout_page=jQuery('#woofastcheckout_checkout_page').val();

	console.log(fastcheckout_enabled + " : "+fastcart_enabled + " : "+fastcheckout_page);

	jQuery.ajax({
		type: "POST",
		url: adminScript.pluginsUrl+"/php/save.php",
		data: { fastcheckout_enabled: fastcheckout_enabled, fastcart_enabled: fastcart_enabled , fastcheckout_page: fastcheckout_page}
	}).done(function( msg ) {

		if(msg){
			 jQuery("#kosch_message").html('<div class="message error">Error: ' + msg +'</div>');
		}else{
			 jQuery("#kosch_message").html('<div class="message success">Options '+'saved.'+'</div>');
		}
		toggleLoading(false);
	});
}

