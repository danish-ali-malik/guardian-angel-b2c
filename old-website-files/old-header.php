<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-77235745-2"></script>
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
gtag('js', new Date());

gtag('config', 'UA-77235745-2', { 'optimize_id': 'GTM-M5HQFR7'});
</script>
<meta name="p:domain_verify" content="c9c7e11578ed50fd04d694e24fa699be"/>
<meta name="google-site-verification" content="f_H8gsuY1Q85yzRm2A0ILM06VoHzXp6rtKfgsp1XyL4" /
<?php
// if (is_user_logged_in()) {
if(false) {
?>
<script>
posthog.identify('<?php echo wp_get_current_user()->ID?>');
posthog.people.set({email: '<?php echo wp_get_current_user()->user_email?>'});;
</script>
<?php
}
?>
  <!-- alia popup-->
  <script src="https://backend.alia-cloudflare.com/public/embed.js?shop=guardian-angel-device-official-store.myshopify.com" async></script>

  <?php if ( function_exists( 'gtm4wp_the_gtm_tag' ) ) { gtm4wp_the_gtm_tag(); } ?>

  <?php // Klarna code - SP added 7-31-23 ?>
  <script async data-environment="production" src="https://osm.klarnaservices.com/lib.js" data-client-id="82c25f85-3a42-5a08-b448-1401276cea3f"></script>
  <script>window.Klarna.OnsiteMessaging.refresh();</script>

  <?php
    // $custom_user_meta = get_user_meta(get_current_user_id(), 'billing_country', true);

    // /**
    //  * Gets the current logged in user's billing country code.
    //
    //  * Returns:
    //  * A string representing the current logged in user's billing country code.
    //  */
    // if ($custom_user_meta != 'US'){
    //     echo "<style>.woocommerce-MyAccount-navigation-link--incentive-program { display: none !important; } </style>";
    // }
  ?>
  <!-- Start of Async Drift Code -->
  <script>
  "use strict";

  !function() {
    var t = window.driftt = window.drift = window.driftt || [];
    if (!t.init) {
      if (t.invoked) return void (window.console && console.error && console.error("Drift snippet included twice."));
      t.invoked = !0, t.methods = [ "identify", "config", "track", "reset", "debug", "show", "ping", "page", "hide", "off", "on" ],
      t.factory = function(e) {
        return function() {
          var n = Array.prototype.slice.call(arguments);
          return n.unshift(e), t.push(n), t;
        };
      }, t.methods.forEach(function(e) {
        t[e] = t.factory(e);
      }), t.load = function(t) {
        var e = 3e5, n = Math.ceil(new Date() / e) * e, o = document.createElement("script");
        o.type = "text/javascript", o.async = !0, o.crossorigin = "anonymous", o.src = "https://js.driftt.com/include/" + n + "/" + t + ".js";
        var i = document.getElementsByTagName("script")[0];
        i.parentNode.insertBefore(o, i);
      };
    }
  }();
  drift.SNIPPET_VERSION = '0.3.1';
  drift.load('kguvhsf9p6x9');
  </script>
  <!-- End of Async Drift Code -->
  <!-- AdBeacon -->
  <script>
  function adBeaconStartRenderingScript() {
      let t = document.createElement("script");
      t.src = "https://app.adbeacon.com/os/k6ct0ltx21tl3tz8/order-received?" + Date.now(),
          t.async = !0,
          document.head.append(t);
  }
  document.addEventListener("DOMContentLoaded", adBeaconStartRenderingScript);
  </script>
  <!-- End AdBeacon -->
