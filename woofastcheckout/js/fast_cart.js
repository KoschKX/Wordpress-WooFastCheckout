wfcovars = woofastcartScript;

var use_option = false;

var addWorking = false;
var removeWorking = false;

var addQeued = true;
var removeQeued = false;

var addCartEvents=[];
var removeCartEvents=[];

var checkForCartEvents;
var checkForCartDelay=100;

var messages_on_left = true;

var cartListObserver;

var qeueTimeOut=5000;
var qeueTick=qeueTimeOut;

var cartListObserver;

var initialized=false;

initCart();

jQuery(document).ready(function() {

	if(use_option){
		getOption('woofastcheckout_cart_enabled',function(result){
			if(result=="true"){
				//initCart();
				if(messages_on_left){
					jQuery('.after-loading-success-message').addClass('left');
				}
				initObserver();
			  attach_add_events();
				attach_remove_events();

				jQuery('head').append( jQuery('<link id="fast_cart_user_style" rel="stylesheet" type="text/css" />').attr('href', wfcovars.pluginsUrl+'css/user.css'));
			}
		});
	}else{
		initObserver();

		attach_add_events();
		attach_remove_events();

		jQuery('head').append( jQuery('<link id="fast_cart_user_style" rel="stylesheet" type="text/css" />').attr('href', wfcovars.pluginsUrl+'css/user.css'));
	}
});


function update_events(){
	//attach_remove_events();
	//console.log("events updated");
}

function update_cart(data){
	jQuery(document.body).trigger('wc_update_cart');
	jQuery(document.body).trigger('updated_cart_totals');
	//jQuery(document.body).trigger('wc_fragments_loaded');

	refresh_cart(data);
	update_cart_subtotal(data);
	update_cart_count();
	//console.log("cart updated");
}

function addCartEvent(btn=null){
	if(!initialized){return;}

	var pid=btn.attr('data-product_id');
	var qty=btn.attr('data-quantity');
	var qty=btn.attr('data-quantity');
	var sku=btn.attr('data-product_sku');

	addWorking=true;
	jQuery.ajax({
		type: 'POST',
		 url:  wfcovars.pluginsUrl+"php/add_to_cart.php",
		data: { id: pid, qty: qty, sku: sku},
		 btn: btn,
		success: function( result ) {
			addWorking=false;

			if(btn.attr('data-stock')==0){
				jQuery(document.body).trigger('removed_from_cart');
				jQuery('#loading-mask').remove();
				jQuery('.product[class*="post-'+pid+'"] .loader-container').remove();
			}else{
				jQuery(document.body).trigger('added_to_cart');
			}

			console.log("added");

			update_cart(result);

			jQuery(document.body).trigger('wc_update_cart');

		},
		error:  function( xhr, status, error ) {
			//console.log(xhr.responseText);
			console.log("add to cart failed");
			addCartEvent(btn);
		}
	});
}

function removeCartEvent(btn=null){
	if(!initialized){return;}

	var pid=btn.attr('data-product_id');
	var cid=btn.attr('data-cart_id');
	var qty=btn.attr('data-quantity');
	var sku=btn.attr('data-product_sku');

	jQuery(this).closest('.mini_cart_item').find('.ajax-loading').show();

	removeWorking=true;
	jQuery.ajax({
		type: 'POST',
		 url: wfcovars.pluginsUrl+"php/add_to_cart.php",
		data: { id: pid, remove: true},
		 btn: btn,
		success: function( result ) {
			removeWorking=false;

			console.log("removed");

			jQuery(btn).closest('.mini_cart_item').remove();

			jQuery(document.body).trigger('removed_from_cart');

			update_cart(result);

			/* VIEW CART PAGE */
				//jQuery(document.body).trigger('wc_update_cart');
				//jQuery(document.body).trigger('updated_cart_totals');
		},
		error:  function( responseText, textStatus, errorThrown ) {
			//console.log("error: "+errorThrown);
			console.log("remove from cart failed");
			removeCartEvent(btn);
		}
	});
}

function refresh_cart(html,useAjax=false){
	if(!useAjax){
		jQuery('#mini-cart .cart_list').html(html);
	}else{
		jQuery.ajax({
			type: 'POST',
			url: wfcovars.pluginsUrl+"php/get_cart_contents.php",
			success: function( result ) {

				console.log("refreshed cart");

				jQuery('#mini-cart .cart_list').html(result);
				//update_cart_count();
				update_cart();
				update_events();
			},
			error:  function( xhr, status, error ) {
				//console.log(xhr.responseText);
				console.log("cart refresh failed");
			}
		});
	}
}

function allowLoadingMask(allow){
	if(allow){
		jQuery('body').addClass('allow_loading_mask');
	}else{
		jQuery('body').removeClass('allow_loading_mask');
	}
}

function update_cart_count(){
	var count=0;
	jQuery('#mini-cart').eq(0).find('.cart_list .quantity').each(function(){
		var item_count=jQuery(this).text().split('×')[0].trim();
		count+=parseInt(item_count);
	});
	jQuery('#mini-cart .cart-items').text(count);
}

function update_cart_subtotal(html,useAjax=false){
	if(useAjax){
		jQuery.ajax({
			type: 'POST',
			url: wfcovars.pluginsUrl+"php/get_cart_subtotal.php",
			success: function( result ) {
				jQuery('#mini-cart .total .woocommerce-Price-amount bdi').html(result);
			},
			error:  function( xhr, status, error ) {
				console.log(xhr.responseText);
			}
		});
	}else{
		var subtotal;
		var currency;
		if(html){
			jQuery('body').append('<div id="fast-checkout-cache" style="display:none">'+html+'</div>');
			subtotal=jQuery('#fast-checkout-cache .fast-checkout').attr('data-subtotal');
			currency=jQuery('#fast-checkout-cache .fast-checkout').attr('data-currency');
			jQuery('#mini-cart .fast-checkout').attr('data-currency',currency);
			jQuery('#mini-cart .fast-checkout').attr('data-subtotal',subtotal);
			//jQuery('#mini-cart .fast-checkout').html(subtotal);
			jQuery('#fast-checkout-cache').remove();
		}
		updateButtonArea();
	}
}

function updateButtonArea(){
	jQuery('#mini-cart .widget_shopping_cart_content > p').remove();
	currency=jQuery('#mini-cart .fast-checkout').attr('data-currency');
	subtotal=jQuery('#mini-cart .fast-checkout').attr('data-subtotal');
	emptymessage=jQuery('#mini-cart .fast-checkout .empty-message').html();
	if(jQuery('#mini-cart .widget_shopping_cart_content .button_area').length==0){
		jQuery('#mini-cart .widget_shopping_cart_content').append('<div class="button_area"></div>');
	}
	if(jQuery('#mini-cart .widget_shopping_cart_content .message_area').length==0){
		jQuery('#mini-cart .widget_shopping_cart_content .cart_list').before('<div class="message_area"></div>');
	}
	if(subtotal>0||jQuery('#mini-cart .mini_cart_item').length>0){
		jQuery('#mini-cart .button_area').html(jQuery('#mini-cart .fast-checkout').html());
		jQuery('#mini-cart .button_area .woocommerce-Price-currencySymbol').html(currency);
		jQuery('#mini-cart .button_area .woocommerce-Price-subtotal').html(parseFloat(subtotal).toFixed(2));
		jQuery('#mini-cart .message_area').html('');
	}else{
		jQuery('#mini-cart .button_area').html('');
		jQuery('#mini-cart .message_area').html(emptymessage);
	}
}

function eventChecker(){
	//console.log("add("+addWorking+")["+addCartEvents.length+"] remove("+removeWorking+")["+removeCartEvents.length+"]");
	qeueTick-=1;
	if(qeueTick<0){console.log("qeue timed out");qeueTick=qeueTimeOut;}
	if(!addWorking){
		if(addCartEvents.length>0){
			addCartEvent(addCartEvents[0],false);
			addCartEvents.splice(0, 1);
			qeueTick=qeueTimeOut;
		}
	}
	if(!removeWorking){
		if(removeCartEvents.length>0){
			removeCartEvent(removeCartEvents[0]);
			removeCartEvents.splice(0, 1);
			qeueTick=qeueTimeOut;
		}
	}
	if(addCartEvents.length==0&&removeCartEvents==0){
		clearInterval(checkForCartEvents);
		qeueTick=qeueTimeOut;
	}
}

function attach_add_events(){
	jQuery(document.body).on("should_send_ajax_request.adding_to_cart", function(event,e) {
		if(!initialized){return;}
		if(addQeued){
			clearInterval(checkForCartEvents);
			checkForCartEvents=setInterval(eventChecker,checkForCartDelay);
			addCartEvents.push(jQuery('.ajax_add_to_cart[data-product_id="'+e[0].dataset['product_id']+'"]'));
		}else{
			addCartEvent(jQuery('.ajax_add_to_cart[data-product_id="'+e[0].dataset['product_id']+'"]'));
		}
		return false;
  	});
}

function attach_remove_events(){
	jQuery( document.body ).on('click', "#mini-cart .remove", function (event) {
		if(!initialized){return;}
		event.preventDefault();
		jQuery(this).closest('.mini_cart_item').find('.ajax-loading').show();
		if(removeQeued){
			clearInterval(checkForCartEvents);
			checkForCartEvents=setInterval(eventChecker,checkForCartDelay);
			removeCartEvents.push(jQuery(this));
		}else{
			removeCartEvent(jQuery(this));
		}
	})
}

function initObserver(){
	var cartListObserver = new MutationObserver(function( mutations ) {
		update_events();
		if(!initialized){
			console.log("cart initialized");
			//update_cart();
			//refresh_cart('',true);
			initialized=true;
		}
		if(jQuery('#mini-cart').hasClass('minicart-opened')){
			allowLoadingMask(true);
		}else{
			allowLoadingMask(false);
		}
	});
	if(jQuery('#mini-cart').length>0){
		cartListObserver.observe(jQuery('#mini-cart')[0], { subtree: true, attributes: true, childList: true, characterData: false});
	}
	//cartListObserver.disconnect();

}

function initCart(){
	//if(jQuery('.woocommerce-thankyou').length>0){console.log("blocked");return;}
	var cart_data=get_cart_frags();
	if(cart_data){
		jQuery("#mini-cart .widget_shopping_cart").html(cart_data['div.widget_shopping_cart_content']);
		var fragsname=get_frags_name();
		if(fragsname!=''){
			console.log('cleared fragments');
			setSessionStorage(fragsname,'');
		}
		update_cart_count();
	}
}

function get_frags_name(){
	var fragsname='';
	var cjs=jQuery('#wc-cart-fragments-js-extra').html();
	if(cjs){
		fragsname = cjs.substring(
	    cjs.indexOf('"fragment_name"'),
	    cjs.lastIndexOf('","')
		).replace('"fragment_name":"','');
	}else{
		return '';
	}
	return fragsname;
}

function get_cart_frags(){
	var cjs=jQuery('#wc-cart-fragments-js-extra').html();
	var fragsname=get_frags_name();

	var cdata='';
	var frag=getSessionStorage(fragsname);
	if(frag&&frag!='undefined'){
		cdata=JSON.parse(frag);
	}
	// console.log(cdata);
	return cdata;
}

function getOption(option,rfunc){
	jQuery.ajax({
		type: "POST",
		url: wfcovars.pluginsUrl+"/php/option.php",
		data: { option: option }
	}).done(function(result) {
		rfunc(result.trim());
	});
}

function setSessionStorage(key,value){return window.sessionStorage.setItem(key,value);}
function getSessionStorage(key){return window.sessionStorage.getItem(key);}
function setCookie(name,value,days) {var expires = '';if (days) {var date = new Date();date.setTime(date.getTime() + (days*24*60*60*1000));expires = '; expires=' + date.toUTCString();}document.cookie = name + '=' + (value || '')  + expires + '; path=/';}
function getCookie(name) {var nameEQ = name + '=';var ca = document.cookie.split(';');for(var i=0;i < ca.length;i++) {var c = ca[i];while (c.charAt(0)==' ') c = c.substring(1,c.length);if (c.indexOf(nameEQ) == 0) return c.substring(nameEQ.length,c.length);}return null;}
function eraseCookie(name) {document.cookie = name +'=; Path=/; Expires=Thu, 01 Jan 1970 00:00:01 GMT;';}
