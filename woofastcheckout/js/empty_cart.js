wfcovars = emptycartScript;

jQuery(document).ready(function() {
	jQuery.ajax({
	    type:       'POST',
	    url:        wfcovars.pluginsUrl+"php/empty_cart.php",
	    data: 		{ order_id: wfcovars.order_id},
	    success:    function( result ) {
	        console.log(result);
					clear_frags();
	    },
	    error:  function( responseText, textStatus, errorThrown ) {
	    }
    });
});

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

function setSessionStorage(key,value){return window.sessionStorage.setItem(key,value);}
function getSessionStorage(key){return window.sessionStorage.getItem(key);}
function setCookie(name,value,days) {var expires = '';if (days) {var date = new Date();date.setTime(date.getTime() + (days*24*60*60*1000));expires = '; expires=' + date.toUTCString();}document.cookie = name + '=' + (value || '')  + expires + '; path=/';}
function getCookie(name) {var nameEQ = name + '=';var ca = document.cookie.split(';');for(var i=0;i < ca.length;i++) {var c = ca[i];while (c.charAt(0)==' ') c = c.substring(1,c.length);if (c.indexOf(nameEQ) == 0) return c.substring(nameEQ.length,c.length);}return null;}
function eraseCookie(name) {document.cookie = name +'=; Path=/; Expires=Thu, 01 Jan 1970 00:00:01 GMT;';}
