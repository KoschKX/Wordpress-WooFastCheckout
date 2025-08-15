var wfcovars = woofastcheckoutScript;

var check_last_order;
var fast_checkout=false;

var orig_thankyou_page=true;

var cart_emptied=false;
var leaving_page=false;

/* FIX PAYPAL STUCK LOADING ON BACK BUTTON */
  jQuery(window).bind("pageshow", function(event) {
      if (event.originalEvent.persisted) {
        if(jQuery('.woocommerce-checkout.processing').length>0){
           console.log("loading-on-init");
        }
      }
  });

jQuery(document).ready(function() {

    if(getQParameterByName("test")){
      console.log("Test");
      return;
    }

    if(jQuery('body').hasClass('woocommerce-order-received')){
      empty_cart(function(){
        console.log('Emptied Cart.');
      })
      return;
    }

    getOption('woofastcheckout_checkout_enabled',function(result){
        if(result=="true"){

            debug('form intialized');

            jQuery("form.woocommerce-checkout").on('checkout_place_order_success', function(event,e) {

                // CHECK IF OPTION IS ENABLED
                if(fast_checkout){

                    event.preventDefault();

                    //* PREVENT IF LEAVING PAGE
                    if(leaving_page){return;}

                    if(e.result=='success'){
                        leaving_page=true;

                        //* OVERRIDE DEFAULT SUBMIT CODE
                        detachUnloadEventsOnSubmit();
                        if(e.status!="failed"){

                          //* REDIRECT TO ORDER COMPLETED PAGE
                            fastRedirect(e.order_id,e.redirect,e.order_key); clear_fast();
                        }
                    }
                    return false;
                }

            });

            jQuery("form.woocommerce-checkout").on('checkout_place_order', function(event) {

                event.preventDefault();

                // REMOVE ERROR CLASS
                jQuery('form[name="checkout"] .woocommerce-error').remove();

                var target=jQuery(event.currentTarget);

                // ADD PROCESSING CLASS
                jQuery('form[name="checkout"]').addClass('processing');

                checkLastOrder(event.currentTarget,function(data){

                    var allow=false; fast_checkout=false;

                    if(!jQuery(".woocommerce-checkout").hasClass("processing")){
                      clear_fast();
                      console.log("checkout error");
                      return;
                    }

                  // CHECK WHICH PAYMENT METHOD WAS CHOSEN
                    if(data.payment_method=="paypal"){
                        allow=false
                        fast_checkout=false;
                    }else if(
                        data.payment_method=="authnet"
                      ||data.payment_method=="cheque"
                    ){
                        allow=true;
                        fast_checkout=true;
                    }

                  // CONTINUE
                    if(allow){
                        if(data&&checkValidation()){
                            if(data.id!=wfcovars.last_order||data.status=="on-hold"){
                                if(data.status=="processing"||data.status=="on-hold"){
                                    console.log("order processed");
                                    leaving_page=true;

                                // REMOVE DEFAULT SUBMIT EVENTS
                                    detachUnloadEventsOnSubmit();

                                    if(data.status!="failed"){
                                        fastRedirect(data.id,false,data.order_key);
                                    }

                                // CLEAR CART FRAGMENTS
                                    clear_fast();

                                }
                            }
                        }
                    }
                });
            });
        }
    })
});

function empty_cart(callback){
  if(cart_emptied){
    callback();
  }else{
    jQuery.ajax({
        type:       'POST',
        url:        wfcovars.pluginsUrl+"php/empty_cart.php",
        data: 		{ order_id: wfcovars.order_id},
        success:    function( result ) {
            //console.log(result);
            clear_frags();

            clear_fast();

            callback();
        },
        error:  function( responseText, textStatus, errorThrown ) {
        }
    });
  }
}

function clear_fast(){
  jQuery(document.body).trigger('wc_update_cart');
  cart_emptied=true;
  clearInterval(check_last_order);
}

function clear_frags(){
  var fragsname=get_frags_name();
  if(fragsname!=''){
    debug('cleared fragments');
    setSessionStorage(fragsname,'');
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
	// debug(cdata);
	return cdata;
}

function fastRedirect(order_id,fallback,key=''){
    var rurl=getFastRedirectURL(order_id,key);
    jQuery('.woocommerce-message').hide();

    if(!rurl){
        if(fallback){
            window.location.replace(e.redirect);
        }else{
            window.location.replace('/');
        }
    }else{
        window.location.replace(rurl);
    }
}

function getFastRedirectURL(order_id,key=''){
    // console.log(wfcovars);
    if(!wfcovars||wfcovars.redirectUrl==''||wfcovars.redirectUrl=='undefined'){
        return false;
    }else{
        if(orig_thankyou_page){
            return '/checkout/order-received/'+order_id+'/?key='+key+'&order_id='+order_id;
        }else{
          if(wfcovars.redirectUrl.slice(-1)=="/"){
              return wfcovars.redirectUrl+"?order_id="+order_id+"&flush_cache=true"+"&empty_cart=true";
          }else{
              return wfcovars.redirectUrl+"/?order_id="+order_id+"&flush_cache=true"+"&empty_cart=true";
          }
        }
    }
}

function checkValidation(){
    //var valid=Query('form[name="checkout"]').attr('novalidate');
    //if(valid="validate"){
    if(jQuery('form[name="checkout"] .woocommerce-error').length==0){
        return true;
    }
    return false;
}

function checkLastOrder(target,rfunc){
    clearInterval(check_last_order);
    check_last_order=setInterval(function(){
      jQuery.ajax({
        type: 'POST',
         url: wfcovars.pluginsUrl+"/php/last_order.php",
        success: function( result ) {
            try {
                var result = JSON.parse(result);
                rfunc(result);
            } catch ( e ) {
                return false;
            }
        },
        error:  function( responseText, textStatus, errorThrown ) {
        }
    });
  },1000);
}

function handleUnloadEvent(e) {
    if((navigator.userAgent.indexOf('MSIE') !== -1 ) || (!!document.documentMode)) {e.preventDefault();return undefined;}
    return true;
}
function attachUnloadEventsOnSubmit() {
    jQuery( window ).on('beforeunload', this.handleUnloadEvent);
}
function detachUnloadEventsOnSubmit(){
    console.log('detach');
   // jQuery( window ).off('beforeunload', this.handleUnloadEvent);
    jQuery( window ).off();
}

function debug(msg){
    console.log(msg);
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

function getQParameterByName(name, url = window.location.href) {
    name = name.replace(/[\[\]]/g, '\\$&');
    var regex = new RegExp('[?&]' + name + '(=([^&#]*)|&|#|$)'),
        results = regex.exec(url);
    if (!results) return null;
    if (!results[2]) return '';
    return decodeURIComponent(results[2].replace(/\+/g, ' '));
}

function setSessionStorage(key,value){return window.sessionStorage.setItem(key,value);}
function getSessionStorage(key){return window.sessionStorage.getItem(key);}
function setCookie(name,value,days) {var expires = '';if (days) {var date = new Date();date.setTime(date.getTime() + (days*24*60*60*1000));expires = '; expires=' + date.toUTCString();}document.cookie = name + '=' + (value || '')  + expires + '; path=/';}
function getCookie(name) {var nameEQ = name + '=';var ca = document.cookie.split(';');for(var i=0;i < ca.length;i++) {var c = ca[i];while (c.charAt(0)==' ') c = c.substring(1,c.length);if (c.indexOf(nameEQ) == 0) return c.substring(nameEQ.length,c.length);}return null;}
function eraseCookie(name) {document.cookie = name +'=; Path=/; Expires=Thu, 01 Jan 1970 00:00:01 GMT;';}
