/**
 * Divulge – phone country-code picker
 * Adds a flag + dialling-code picker (intl-tel-input 23.8.1) to every phone / WhatsApp field:
 * the WP Travel Engine trip enquiry form, the quick-quote and price-guide forms, and CF7 phone fields.
 * - Default country from the visitor's browser region; the trip form's Country dropdown also sets it.
 * - On submit the field is rewritten as a full international number (e.g. +447700900123),
 *   so lead emails and the WhatsApp follow-up link always have the right code.
 * - Phones get a full-screen searchable country list; PCs get a dropdown with search.
 * - Library files load only on pages that have a phone field. Nothing is ever blocked:
 *   an unusual number is flagged with a hint but can still be sent.
 * WPCode: PHP Snippet, Auto Insert, Run Everywhere.
 */
add_action( 'wp_footer', function () {
	if ( is_admin() ) {
		return;
	}
	?>
	<style>
	.iti, #wte_enquiry_form_scroll_wrapper form .iti{width:100% !important; max-width:100% !important; display:block;}
	.iti input[type=tel], .iti input[type=text], #wte_enquiry_form_scroll_wrapper form .iti input[type=tel], #wte_enquiry_form_scroll_wrapper form .iti input[type=text]{width:100% !important;}
	.iti div, #wte_enquiry_form_scroll_wrapper form .iti div{width:auto !important; max-width:none !important;}
	.iti .iti__country-container, #wte_enquiry_form_scroll_wrapper form .iti .iti__country-container{z-index:2; width:auto !important; max-width:none !important; padding:0 !important; margin:0 !important;}
	.iti .iti__selected-country, #wte_enquiry_form_scroll_wrapper form .iti .iti__selected-country{width:auto !important; max-width:none !important; height:100% !important; min-width:0 !important; min-height:0 !important; display:flex !important; align-items:center !important; gap:6px; background:transparent !important; color:#1b1b1b !important; padding:0 8px 0 12px !important; margin:0 !important; border:0 !important; border-right:1px solid #e5ddd3 !important; box-shadow:none !important; border-radius:6px 0 0 6px !important; font-size:14px !important; font-weight:400 !important; line-height:1 !important; text-transform:none !important; letter-spacing:0 !important;}
	.iti .iti__selected-country:hover, .iti .iti__selected-country:focus, #wte_enquiry_form_scroll_wrapper form .iti .iti__selected-country:hover, #wte_enquiry_form_scroll_wrapper form .iti .iti__selected-country:focus{background:rgba(4,61,14,.05) !important; color:#1b1b1b !important;}
	.iti .iti__selected-country-primary, #wte_enquiry_form_scroll_wrapper form .iti .iti__selected-country-primary{display:flex !important; align-items:center; gap:4px; width:auto !important; padding:0 !important; background:none !important;}
	.iti .iti__flag, .iti__flag, #wte_enquiry_form_scroll_wrapper form .iti .iti__flag{width:20px !important; max-width:20px !important; height:15px !important; display:inline-block !important; flex:none !important; margin:0 !important;}
	.iti .iti__arrow, #wte_enquiry_form_scroll_wrapper form .iti .iti__arrow{width:0 !important; margin-left:4px !important;}
	.iti .iti__selected-dial-code, #wte_enquiry_form_scroll_wrapper form .iti .iti__selected-dial-code{width:auto !important; font-size:14px; color:#1b1b1b !important; margin:0 !important;}
	.iti .iti__dropdown-content, #wte_enquiry_form_scroll_wrapper form .iti .iti__dropdown-content{width:320px !important; max-width:92vw !important;}
	.iti--container, .iti__dropdown-content{z-index:1000001 !important;}
	.iti__country-list{margin:0 !important; padding:0 !important; list-style:none !important;}
	.iti__country{display:flex !important; align-items:center; gap:8px; margin:0 !important; padding:10px 12px !important; font-size:15px; color:#1b1b1b !important;}
	.iti__dial-code{color:#5b6b66 !important;}
	.iti__country-name{white-space:nowrap; overflow:hidden; text-overflow:ellipsis;}
	.iti__search-input{font-size:16px !important; padding:10px 12px !important; width:100% !important;}
	.dvg-tel-hint{display:none; font-size:12px; color:#b54708; margin:4px 0 0;}
	.iti.dvg-tel-bad + .dvg-tel-hint{display:block;}
	@media (max-width:767px){ .iti__selected-dial-code{font-size:15px !important;} }
	</style>
	<script>
	(function () {
		var V = 'https://cdn.jsdelivr.net/npm/intl-tel-input@23.8.1/build/';
		var SEL = '#enquiry_contact, input[type="tel"], input[name*="phone" i], input[name*="whatsapp" i]';
		function fields() {
			return Array.prototype.filter.call(document.querySelectorAll(SEL), function (i) {
				return !i.closest('#wpadminbar') && !i.dataset.dvgIti && i.type !== 'hidden';
			});
		}
		function region() {
			var l = (navigator.languages && navigator.languages[0]) || navigator.language || '';
			var m = l.match(/-([A-Za-z]{2})$/);
			return m ? m[1].toLowerCase() : 'us';
		}
		var waiting = null;
		function load(done) {
			if (window.intlTelInput) return done();
			if (waiting) return waiting.push(done);
			waiting = [done];
			var c = document.createElement('link'); c.rel = 'stylesheet'; c.href = V + 'css/intlTelInput.min.css'; document.head.appendChild(c);
			var s = document.createElement('script'); s.src = V + 'js/intlTelInput.min.js'; s.onload = function () { waiting.forEach(function (f) { f(); }); }; document.head.appendChild(s);
		}
		function setup(input) {
			input.dataset.dvgIti = '1';
			if (input.type === 'text') input.setAttribute('inputmode', 'tel');
			var iti = window.intlTelInput(input, {
				initialCountry: region(),
				countryOrder: ['us', 'gb', 'de', 'ke', 'in', 'ae'],
				separateDialCode: true,
				countrySearch: true,
				autoPlaceholder: 'off',
				formatOnDisplay: false,
				utilsScript: V + 'js/utils.js'
			});
			input._dvgIti = iti;
			// The theme forces its own input padding: make room for the flag and code.
			function pad() {
				var cc = input.closest('.iti') && input.closest('.iti').querySelector('.iti__country-container');
				if (cc && cc.offsetWidth) input.style.setProperty('padding-left', (cc.offsetWidth + 10) + 'px', 'important');
			}
			pad(); setTimeout(pad, 300); setTimeout(pad, 1500);
			input.addEventListener('countrychange', function () { setTimeout(pad, 0); });
			input.addEventListener('focus', pad);
			var hint = document.createElement('p');
			hint.className = 'dvg-tel-hint';
			hint.textContent = 'Please check this number and the country code.';
			var wrap = input.closest('.iti') || input;
			wrap.parentNode.insertBefore(hint, wrap.nextSibling);
			input.addEventListener('blur', function () {
				var bad = input.value.trim() !== '' && window.intlTelInput.utils && !iti.isValidNumber();
				wrap.classList.toggle('dvg-tel-bad', !!bad);
			});
			input.addEventListener('input', function () { wrap.classList.remove('dvg-tel-bad'); });
			// Trip enquiry form: picking a country also sets the dialling code (until the visitor picks one themselves).
			var form = input.form, picked = false;
			input.addEventListener('countrychange', function () { picked = true; });
			var sel = form && form.querySelector('#enquiry_country, select[name*="country" i]');
			if (sel) {
				sel.addEventListener('change', function () {
					if (picked && input.value.trim()) return;
					var name = (sel.options[sel.selectedIndex] || {}).text || '';
					name = name.toLowerCase().replace(/\s*\(.*$/, '').trim();
					var hit = window.intlTelInput.getCountryData().filter(function (c) {
						var n = c.name.toLowerCase();
						return n === name || n.indexOf(name) === 0 || name.indexOf(n.replace(/\s*\(.*$/, '')) === 0;
					})[0];
					if (hit) { iti.setCountry(hit.iso2); picked = false; }
				});
			}
		}
		// Before any form handler runs, write the full international number into the field.
		function fill(form) {
			if (!form) return;
			Array.prototype.forEach.call(form.querySelectorAll('[data-dvg-iti]'), function (i) {
				var iti = i._dvgIti, v = i.value.trim();
				if (!iti || v === '' || v.charAt(0) === '+') return;
				var n = iti.getNumber();
				if (!n || n.charAt(0) !== '+') n = '+' + iti.getSelectedCountryData().dialCode + v.replace(/[^\d]/g, '').replace(/^0+/, '');
				i.value = n;
			});
		}
		document.addEventListener('submit', function (e) { fill(e.target); }, true);
		document.addEventListener('click', function (e) {
			var b = e.target.closest && e.target.closest('button, input[type="submit"]');
			if (b && b.form && !b.closest('.iti')) fill(b.form);
		}, true);
		function run() {
			var f = fields();
			if (f.length) load(function () { fields().forEach(setup); });
		}
		if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', run); else run();
		// Forms that appear later (popups, tabs): check again.
		setTimeout(run, 2500);
		document.addEventListener('click', function () { setTimeout(run, 400); });
	})();
	</script>
	<?php
}, 120 );
