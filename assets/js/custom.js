(function($){
	"use strict";
	$(document).ready(function(){
		// handle shop page filter
		$(window).load(function() {
			var body = document.querySelector('body');
// 			    var freeBtn = $('#wpf_secondary_filter_40');
			    var allFilterBtn = $('.wpf_item_wpf_cat li:first-child input');
// 			    freeBtn.attr("checked", "checked");
		
			if ( true === body.classList.contains('post-type-archive-product') ) {
			allFilterBtn.attr("checked", "checked");
			}
		});
		
		// handle my account page form
		var loginForm = $('.takeui-login__form');
		var registerForm = $('.takeui-register__form');

		$('.switch__login').on( 'click', function() {
			$(loginForm).hide();
			$(registerForm).show();
		} );

		$('.switch__regsiter').on( 'click', function() {
			$(loginForm).show();
			$(registerForm).hide();
		} );
		
		// handele auto download free item
		var freeTemplate = $('.page-template-single-product-free');
		var downloadBtn = $('.download_freebie');

		if ( freeTemplate.length > 0 ) {
			$(window).load(function() {
				downloadBtn[0].click();
				var vv = downloadBtn.attr('href');
				console.log(downloadBtn);
			});
		}
		
		// handele single product description wrap
		var getSidebar = $('.takeui__single_product_sidebar_wrapper');
		var singleMetaInfo = $('.takeui-product__meta_infos');
		var singleExtraFeatures = $('.takeui-product__extra_features');
		var singleDesc = $('.single-product .woocommerce-tabs');
		var sumEleHeight = singleMetaInfo.outerHeight(true) + singleExtraFeatures.outerHeight(true);
		var heightCalc = getSidebar.outerHeight() - 535;

		singleDesc.css({
			'top'	: '-'+heightCalc+'px',
// 			'margin-bottom': '-66px'
			'margin-bottom': '-'+(heightCalc-100)+'px'
		})
		
		var sidebar = document.querySelector(".takeui__single_product_sidebar_wrapper")
		var relatedProduct = document.querySelector(".takeui-related");
		if (relatedProduct) {
			document.addEventListener('scroll', function() {
				if ( window.scrollY > 280 && window.scrollY + 600 < relatedProduct.offsetTop ) {
					sidebar.classList.add('takeui__single_product_sidebar_wrapper-sticky');
				} else {
					sidebar.classList.remove('takeui__single_product_sidebar_wrapper-sticky');
				}
			});	
		}
		
		/*-- Handle copy coupon code --*/
		$('.cp-btn').click(function (e) {
		   e.preventDefault();
		   var copyText = $(this).attr('href');

		   document.addEventListener('copy', function(e) {
			  e.clipboardData.setData('text/plain', copyText);
			  e.preventDefault();
		   }, true);

		   document.execCommand('copy');  
		   alert('copied text: ' + copyText); 
		 });
	});
})(this.jQuery);