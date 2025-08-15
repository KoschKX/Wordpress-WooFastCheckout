jQuery(document).ready(function() {
	highlightCheckoutNotEnough();
	fixCheckOutTable();
})
function highlightCheckoutNotEnough(){
	jQuery('.not_enough').each(function(){
			var sku=jQuery(this).text();
			var btn=jQuery('.remove-product[data-product_sku="'+sku+'"]');
			var itm=btn.closest('.cart_item');
			itm.addClass('error-not-enough');
	});
}

function fixCheckOutTable(){
	if(jQuery('body').hasClass('woocommerce-cart')){
		// jQuery('.cart_item .product-stock').hide();
		jQuery('.woocommerce-cart-form__contents .cart_item').each(function(){
				var obj = jQuery(this);
				var sku = obj.find('.product-sku').text();
				var stk = parseInt(obj.find('.product-stock .stock_amt').text());
				var qty = parseInt(obj.find('.qty').val());
				var btn = obj.find('button.plus');

				if(stk<0){stk=0;}
				if(qty<0){qty=0;}

				var sobj=jQuery('#qty_data .item[data-sku="'+sku+'"]');

				//var sqty=parseInt(sobj.find('.qty').text());
				//var sstk=parseInt(sobj.find('.stk').text());
        var sqty=0;
        var sstk=0;
        var val=sobj.find('.val').text();
        var orders=val.split(",");
        for(var o=0;o<orders.length;o++){
          var order=orders[o].split("|");
          if(order[0]=="c"){sqty-=parseInt(order[1]);}
          if(order[0]=="p"){sqty+=parseInt(order[1]);}
          sstk=order[2];
        }
        console.log(val);

				if(sstk==stk){
						obj.append('<span>q:'+sqty+' s:'+sstk+'</span>');
						stk=sstk-sqty;
				}

				if(stk<0){stk=0;}
				if(qty<0){qty=0;}

				//console.log(stk + " : "+qty);
				if(qty>stk){
						//console.log(qty+" : "+stk);
						obj.addClass('not_enough');
						obj.find('.qty').val(stk);
						obj.find('.qty').attr('value',stk);
						obj.find('.qty').attr('max',stk);
						if(stk==0){
							obj.find('.qty').attr('step',0);
						}
						setTimeout(function(){
							obj.find('.qty').trigger("change");
						},1000);
						//jQuery('button[name="update_cart"]').prop('disabled', false);
						//jQuery('button[name="update_cart"]').attr('aria-disabled','false');
				}
		})
	}
}
