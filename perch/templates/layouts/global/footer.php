	<footer>
		<div class="restrict columns">
			<div class="column flow">
				<!-- Begin MailChimp Signup Form -->
				<h3>Subscribe to our Mailing List</h3>
				<p>Get the latest updates from Baytown Holiday Cottages in your inbox.</p>
				<div id="mc_embed_signup">
					<form action="https://baytownholidaycottages.us17.list-manage.com/subscribe/post?u=564182760866e50cfae046652&amp;id=3e15734937" method="post" id="mc-embedded-subscribe-form" name="mc-embedded-subscribe-form" class="validate" target="_blank" novalidate>
					    <div id="mc_embed_signup_scroll">
						<input type="email" value="" name="EMAIL" class="email" id="mce-EMAIL" placeholder="you@example.com" required>
					    <!-- real people should not fill this in and expect good things - do not remove this or risk form bot signups-->
					    <div style="position: absolute; left: -5000px;" aria-hidden="true"><input type="text" name="b_564182760866e50cfae046652_3e15734937" tabindex="-1" value=""></div>
					    <div class="clear"><input type="submit" value="Subscribe" name="subscribe" id="mc-embedded-subscribe" class="button"></div>
					    </div>
					</form>
				</div>
				<!--End mc_embed_signup-->
			</div>
			<div class="column flow">
				<h3>Quick Links</h3>
				<ul>
					<li><a href="/">Home</a></li>
					<li><a href="/our-cottages">Accommodation</a></li>
					<li><a href="/the-local-area">Robin Hood's Bay</a></li>
					<li><a href="/news">Blog</a></li>
					<li><a href="/contact">Contact</a></li>
				</ul>
				<img src="/assets/images/champions-25.webp" alt="" style="width:100px;height:auto;"/>
			</div>
			<div class="column lightwidget flow">
				<h3>Instagram</h3>
				<!-- LightWidget WIDGET --><script src="https://cdn.lightwidget.com/widgets/lightwidget.js"></script><iframe src="https://cdn.lightwidget.com/widgets/be3a583a7c8d5345b0b8d0bddbdd7d83.html" class="lightwidget-widget" style="width:100%;border:0;overflow:hidden;" title="LightWidget Instagram Feed"></iframe>
			</div>
			<div class="column flow">
				<h3>Get in Touch</h3>
				<p>07703 457229 &bull; <a href="mailto:info@baytownholidaycottages.co.uk">Email</a></p>
				<h3>Social Media</h3>
				<ul class="social">
					<li class="inline"><a href="http://instagram.com/baytownholidaycottages" target="_blank"><i class="fa fa-instagram fa-3x"></i><span>Follow us on Instagram</span></a></li>
					<li class="inline"><a href="https://www.facebook.com/baytownholidaycottages" target="_blank"><i class="fa fa-facebook-official fa-3x"></i><span>Follow us on Facebook</span></a></li>
					<li class="inline"><a href="https://www.threads.com/@baytownholidaycottages" target="_blank"><i class="fa-brands fa-threads fa-3x"></i><span>Follow us on Threads</span></a></li>
					<li class="inline"><a href="https://www.pinterest.co.uk/baytownholidaycottages/" target="_blank"><i class="fa fa-pinterest fa-3x"></i><span>Follow us on Pinterest</span></a></li>
				</ul>
				<h3>Snail Mail</h3>
				<p class="smaller">Baytown Holiday Cottages Ltd<br>
				7, Castle Road,<br>
				Whitby,<br>
				North Yorkshire,<br>
				YO21 3NJ</p>
			</div>
		</div>
		<div class="copyright">
			<div class="restrict">
				<ul>
					<li>&copy; Baytown Holiday Cottages Ltd <?= date('Y') ?> &bull; <a href="/privacy-policy">Privacy Policy</a></li>
					<li><a href="https://hellotechnology.co.uk" title="Website Design, Development and Hosting in Whitby, North Yorkshire">Website Design Whitby</a></li>
				</ul>
			</div>
		</div>
	</footer>
	
	<script src="https://kit.fontawesome.com/b1c527b17b.js" crossorigin="anonymous"></script>
	
	<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@6.0/dist/fancybox/fancybox.umd.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/carousel/carousel.umd.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/carousel/carousel.thumbs.umd.js"></script>
	
	<script src="//downloads.mailchimp.com/js/signup-forms/popup/embed.js" data-dojo-config="usePlainJson: true, isDebug: false"></script>
	<script>require(["mojo/signup-forms/Loader"], function(L) { L.start({"baseUrl":"mc.us17.list-manage.com","uuid":"564182760866e50cfae046652","lid":"3e15734937"}) })</script>
	
	<script async src="https://www.googletagmanager.com/gtag/js?id=G-351R1CN4V6"></script>
	<script>
		window.dataLayer = window.dataLayer || [];
		function gtag(){dataLayer.push(arguments);}
		gtag('js', new Date());
		
		gtag('config', 'G-351R1CN4V6');
	</script>
	
	<script>
		$(document).ready(function(){
			$('.tab').hide();
			$('.tab.about').show();
			$('.tabs ul.tab-control li a').click(function(){
				var tab = $(this).attr('title');
				$('.tabs .tab').hide();
				$('.tab.'+tab).show();
				$('.tabs ul.tab-control li').removeClass('active');
				$(this).parent().addClass('active');
			});
			
			/* ---- Main menu: slide-in panel + collapsible sub-menus ---- */
			(function(){
				var $nav = $('.navigation nav');
				if(!$nav.length) return;
				var $backdrop = $('<div class="nav-backdrop"></div>').appendTo('.navigation');
				var isMobile = function(){ return window.matchMedia('(max-width:1010px)').matches; };

				// Add a chevron toggle + animation wrapper to every item with a sub-menu
				$nav.find('li').each(function(){
					var $li = $(this);
					var $sub = $li.children('ul').first();
					if(!$sub.length) return;
					$li.addClass('has-sub');
					var $parentLink = $li.children('a').first();
					var $wrap = $('<div class="sub-wrap"></div>').insertBefore($sub).append($sub);
					var $btn = $('<button class="sub-toggle" type="button" aria-expanded="false" aria-label="Toggle sub-menu"><span class="chev"></span></button>').insertBefore($wrap);

					// Keep the parent's own page reachable from inside the sub-menu
					var href = $parentLink.attr('href');
					if(href){
						$('<li class="parent-page"><a href="'+href+'">'+$.trim($parentLink.text())+' &ndash; overview</a></li>').prependTo($sub);
					}

					function toggle(e){
						e.preventDefault();
						var open = $li.toggleClass('open').hasClass('open');
						$btn.attr('aria-expanded', open ? 'true' : 'false');
					}
					$btn.on('click', toggle);
					// On mobile, tapping the parent name reveals the sub-menu instead of navigating
					$parentLink.on('click', function(e){ if(isMobile()) toggle(e); });
				});

				function openMenu(){ $nav.addClass('show'); $backdrop.addClass('show'); $('body').addClass('nav-open'); }
				function closeMenu(){ $nav.removeClass('show'); $backdrop.removeClass('show'); $('body').removeClass('nav-open'); }

				$('.navigation button.menu').on('click', openMenu);
				$('nav button.close').on('click', closeMenu);
				$backdrop.on('click', closeMenu);
				$(document).on('keyup', function(e){ if(e.key === 'Escape') closeMenu(); });
			})();

			$('.property-search button').click(function(){
				var $btn = $(this);
				var isOpen = $btn.next('form').toggleClass('is-open').hasClass('is-open');
				$btn.toggleClass('is-open', isOpen).text(isOpen ? 'Hide Search' : 'Property Search');
			});
			
			$('ul.accordion li h3').click(function(){
				$(this).next('div div').toggleClass('active');
			});

			/* ---- Booking modal: arrival date -> nights -> live price -> /booking ---- */
			(function(){
				var $modal = $('#bm-modal');
				if(!$modal.length) return;
				var state = { date:'', unit:'', min:1, max:1, nights:1 };

				function pad(n){ return (n < 10 ? '0' : '') + n; }
				function toDate(iso){ var p = String(iso).split('-'); return new Date(p[0], p[1]-1, p[2]); }
				function fmt(iso){
					return toDate(iso).toLocaleDateString('en-GB', { weekday:'short', day:'numeric', month:'short', year:'numeric' });
				}
				function addNights(iso, n){
					var d = toDate(iso); d.setDate(d.getDate() + n);
					return d.getFullYear() + '-' + pad(d.getMonth()+1) + '-' + pad(d.getDate());
				}

				function fetchPrice(){
					$('#bm-loading').prop('hidden', false);
					$('#bm-price-result').empty();
					$('#bm-error').prop('hidden', true);
					$.post('/booking/get-price-top?r=' + Math.random(), {
						unit: state.unit, arrival: state.date, nights: state.nights
					}).done(function(data){
						$('#bm-loading').prop('hidden', true);
						// Relabel the deposit line for the modal only (shared /get-price endpoint)
						$('#bm-price-result').html(String(data).replace('Deposit Due Today', 'Amount Due Today'));
					}).fail(function(){
						$('#bm-loading').prop('hidden', true);
						$('#bm-error').prop('hidden', false);
					});
				}

				function render(){
					$('#bm-arrival').text(fmt(state.date));
					$('#bm-departure').text(fmt(addNights(state.date, state.nights)));
					$('#bm-nights').val(state.nights);
					// Keep the hidden /booking form in sync (names match what booking.php reads)
					$('#bm-f-date').val(state.date);
					$('#bm-f-unit').val(state.unit);
					fetchPrice();
				}

				// Fetch the valid "length of stay" options, applying the same min-stay /
				// changeover rules as the "Your Stay" block on the /booking page.
				function populateNights(){
					var $sel  = $('#bm-nights');
					var $book = $('#bm-book');
					$sel.prop('disabled', true).html('<option>Loading&hellip;</option>');
					$book.prop('disabled', true);
					$('#bm-error').prop('hidden', true);
					$('#bm-price-result').empty();
					$('#bm-loading').prop('hidden', false);

					$.post('/perch/templates/pages/booking_get_nights.php?r=' + Math.random(), {
						unit: state.unit, arrival: state.date
					}).done(function(data){
						var opts = (data && data.options) ? data.options : [];
						$('#bm-loading').prop('hidden', true);
						if(!opts.length){
							$sel.html('<option>Not available online</option>').prop('disabled', true);
							$book.prop('disabled', true);
							$('#bm-price-result').html('<p class="bm-free-text">These dates aren\u2019t available to book online &mdash; please call us on 07703&nbsp;457229.</p>');
							return;
						}
						var html = '';
						opts.forEach(function(o){ html += '<option value="' + o.nights + '">' + o.label + '</option>'; });
						$sel.html(html).prop('disabled', false);
						$book.prop('disabled', false);
						state.nights = parseInt(opts[0].nights, 10) || state.min;
						render();
					}).fail(function(){
						// Endpoint unreachable — fall back to the plain min..max range
						$('#bm-loading').prop('hidden', true);
						var html = '';
						for(var n = state.min; n <= state.max; n++){
							html += '<option value="' + n + '">' + n + ' Night' + (n > 1 ? 's' : '') + '</option>';
						}
						$sel.html(html).prop('disabled', false);
						$book.prop('disabled', false);
						state.nights = state.min;
						render();
					});
				}

				function openModal(btn){
					var $td = $(btn).closest('td');
					state.date = String($(btn).data('date'));
					state.unit = String($(btn).data('unit'));
					state.min  = parseInt($td.attr('data-min'), 10) || 1;
					state.max  = parseInt($td.attr('data-max'), 10) || state.min;
					if(state.max < state.min){ state.max = state.min; }
					state.nights = state.min;
					$('#bm-arrival').text(fmt(state.date));
					$('#bm-departure').text('\u2014');
					$('#bm-f-date').val(state.date);
					$('#bm-f-unit').val(state.unit);
					populateNights();
					$modal.prop('hidden', false);
					$('body').addClass('bm-open');
				}
				function closeModal(){
					$modal.prop('hidden', true);
					$('body').removeClass('bm-open');
				}

				// Calendars are injected via AJAX, so delegate the arrival click.
				$(document).on('click', '.cal-arrival-btn', function(e){ e.preventDefault(); openModal(this); });
				$('#bm-nights').on('change', function(){ state.nights = parseInt(this.value, 10) || state.min; render(); });
				$('#bm-close, #bm-cancel').on('click', closeModal);
				$modal.on('click', function(e){ if(e.target === this){ closeModal(); } });
				$(document).on('keyup', function(e){ if(e.key === 'Escape' && !$modal.prop('hidden')){ closeModal(); } });
				// "Book Now" is a submit button for #bm-form (below), which POSTs
				// arrivalDate + unit + nights to /booking — no extra JS needed.
			})();
		});
		Fancybox.bind("[data-fancybox]", {
		  // Your custom options
		});
	</script>

	<!-- Booking modal: opened from a calendar arrival date (.cal-arrival-btn) -->
	<div class="bm-overlay" id="bm-modal" hidden>
		<div class="bm-panel" role="dialog" aria-modal="true" aria-labelledby="bm-title">
			<button class="bm-close" type="button" id="bm-close" aria-label="Close">&times;</button>
			<h2 id="bm-title">Book Your Stay</h2>
			<div class="bm-dates">
				<div>
					<span class="bm-label">Arrival</span>
					<strong id="bm-arrival">&mdash;</strong>
				</div>
				<div class="bm-arrow" aria-hidden="true">&rarr;</div>
				<div>
					<span class="bm-label">Departure</span>
					<strong id="bm-departure">&mdash;</strong>
				</div>
			</div>
			<div class="bm-nights-row">
				<label for="bm-nights">Number of nights</label>
				<select class="bm-nights-select" id="bm-nights" name="nights" form="bm-form"></select>
			</div>
			<div class="bm-price-wrap">
				<p class="bm-loading" id="bm-loading" hidden>Calculating price&hellip;</p>
				<div class="bm-price-result" id="bm-price-result"></div>
				<p class="bm-error" id="bm-error" hidden>Sorry, we couldn&rsquo;t fetch a price online &mdash; please call us on 07703&nbsp;457229.</p>
			</div>
			<form class="bm-form" id="bm-form" method="post" action="/booking" hidden>
				<input type="hidden" name="arrivalDate" id="bm-f-date" value="">
				<input type="hidden" name="unit" id="bm-f-unit" value="">
			</form>
			<div class="bm-actions">
				<button type="button" class="bm-btn bm-btn--ghost" id="bm-cancel">Cancel</button>
				<button type="submit" form="bm-form" class="bm-btn bm-btn--primary" id="bm-book">Book Now</button>
			</div>
		</div>
	</div>
	<!-- Cottage chat widget — styled by the .btcw- rules in assets/css/style.css -->
	<div class="btcw-wrap" id="btcw">
		<div class="btcw-panel" id="btcw-panel">
			<div class="btcw-bar">
				<div class="btcw-bar-icon">&#128172;</div>
				<div class="btcw-bar-text">
					<strong>Baytown Cottages</strong>
					<span>Ask about availability &amp; our cottages</span>
				</div>
				<button type="button" class="btcw-close" id="btcw-close" aria-label="Close chat">&times;</button>
			</div>
			<iframe class="btcw-iframe" id="btcw-iframe" title="Baytown Cottages chat" data-src="/cottage-chatbot/public/index.html"></iframe>
		</div>
		<button type="button" class="btcw-trigger" id="btcw-trigger" aria-label="Chat with us">
			<span class="btcw-dot" id="btcw-dot"></span>
			<svg class="btcw-icon-open" width="26" height="26" viewBox="0 0 24 24" aria-hidden="true">
				<path fill="#fff" d="M12 3C6.86 3 3 6.58 3 11c0 2.37 1.16 4.47 3 5.94V21l3.5-1.93c.8.22 1.64.34 2.5.34 5.14 0 9-3.58 9-8s-3.86-8-9-8Zm-4 9a1.1 1.1 0 1 1 0-2.2 1.1 1.1 0 0 1 0 2.2Zm4 0a1.1 1.1 0 1 1 0-2.2 1.1 1.1 0 0 1 0 2.2Zm4 0a1.1 1.1 0 1 1 0-2.2 1.1 1.1 0 0 1 0 2.2Z"/>
			</svg>
			<svg class="btcw-icon-close" width="22" height="22" viewBox="0 0 24 24" aria-hidden="true">
				<path d="M6 6l12 12M18 6 6 18" stroke="#fff" stroke-width="2.3" stroke-linecap="round"/>
			</svg>
		</button>
	</div>
	<script>
	(function(){
		var wrap     = document.getElementById('btcw');
		if(!wrap) return;
		var trigger  = document.getElementById('btcw-trigger');
		var panel    = document.getElementById('btcw-panel');
		var closeBtn = document.getElementById('btcw-close');
		var iframe   = document.getElementById('btcw-iframe');
		var dot      = document.getElementById('btcw-dot');
		var loaded   = false;

		var BTCW_OPEN_KEY = 'btcw_open';
		var BTCW_OPEN_TTL = 7 * 24 * 60 * 60 * 1000; // remember the open/closed state for 7 days
		function saveOpen(isOpen){
			try { localStorage.setItem(BTCW_OPEN_KEY, JSON.stringify({ open: isOpen, ts: Date.now() })); } catch(e){}
		}

		function openChat(){
			if(!loaded){ iframe.src = iframe.getAttribute('data-src'); loaded = true; } // lazy-load the chatbot on first open
			wrap.classList.add('btcw-is-open');
			panel.classList.add('btcw-open');
			trigger.setAttribute('aria-label','Close chat');
			if(dot){ dot.classList.remove('btcw-dot-show'); }
			saveOpen(true);
		}
		function closeChat(){
			wrap.classList.remove('btcw-is-open');
			panel.classList.remove('btcw-open');
			trigger.setAttribute('aria-label','Chat with us');
			saveOpen(false);
		}
		trigger.addEventListener('click', function(){
			if(wrap.classList.contains('btcw-is-open')){ closeChat(); } else { openChat(); }
		});
		closeBtn.addEventListener('click', closeChat);
		document.addEventListener('keyup', function(e){
			if(e.key === 'Escape' && wrap.classList.contains('btcw-is-open')){ closeChat(); }
		});

		// Reopen automatically if the visitor had the chat open (within the last 7 days)
		(function restoreOpen(){
			var data;
			try { data = JSON.parse(localStorage.getItem(BTCW_OPEN_KEY) || 'null'); } catch(e){ return; }
			if(data && data.open && data.ts && (Date.now() - data.ts) < BTCW_OPEN_TTL){ openChat(); }
		})();

		// Gentle nudge: reveal the notification dot a few seconds after load
		if(dot){ setTimeout(function(){ if(!wrap.classList.contains('btcw-is-open')){ dot.classList.add('btcw-dot-show'); } }, 4000); }
	})();
	</script>
</body>
</html>