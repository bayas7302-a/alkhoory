=== FIERRO Shipping & WhatsApp Orders ===
Version: 1.2.1
Requires: WooCommerce

UAE delivery by emirate, GCC flat rates paid at checkout, and WhatsApp order requests for every other country.

== Where to change things ==
* Delivery charges and the delivery-time text: WooCommerce → Settings → Shipping.
  - "UAE – Same day" zone (Dubai, Sharjah, Ajman): Flat rate → Cost (25) and Method title ("Same Day Delivery").
  - "UAE – Next day" zone (Abu Dhabi & Al Ain, Umm Al Quwain, Ras Al Khaimah, Fujairah, Remote areas): Flat rate → Cost (35) and title ("Next Day Delivery").
  - The method title is shown under the price at checkout as the sub text.
  - Free shipping over AED 150 is a separate "Free shipping" method in each UAE zone. Edit the minimum, or delete it to always charge.
  - GCC zones (Kuwait 40, Bahrain 40, Qatar 55, Oman – Muscat & Salalah 50, Oman – other areas 55): Flat rate → Cost and title. These customers pay by card at checkout like UAE customers (no free shipping).
  - Oman shows an "Area" dropdown (Muscat / Salalah / Other areas). Keep the "Oman – Muscat & Salalah" zone ABOVE "Oman – other areas" in the zone list.
  - To give another country a fixed rate (e.g. Saudi Arabia), add a zone for it with a Flat rate: it then pays at checkout instead of WhatsApp.
* Every other country: zone "Locations not covered by your other zones" → "International – fee confirmed on WhatsApp".
* WhatsApp number, title and button text: WooCommerce → Settings → Payments → Order via WhatsApp.

== International orders ==
1. The customer fills in the checkout and clicks "Send order on WhatsApp".
2. The order is saved as "Awaiting shipping fee" (you get the New order email) and WhatsApp opens with the products, address and contact details.
3. On the order screen, type the fee in the "International shipping fee" box and click Update. The total is recalculated.
4. Tick "Email the payment link to the customer" (or copy the payment link from the box into WhatsApp). The status becomes "Payment link sent".
5. When the customer pays, the order moves to Processing as usual.

== Remote areas ==
Choosing "Remote areas" as the emirate shows a second list: Khor Fakkan, Kalba, Dibba, Masfout, Masafi, Other outlying location. The choice is added to the city line of the address on the order and emails.

== Free UAE delivery amount ==
WooCommerce → Settings → Shipping → Shipping settings → "Free UAE delivery from" (AED). It sets the Free shipping minimum in every UAE zone. Leave it empty to turn free UAE delivery off.
Show the amount anywhere (converted to the visitor's currency) with [fierro_free_shipping_amount]. It takes the same options as [fierro_convert], e.g. [fierro_free_shipping_amount color="white"].
The cart's "X away from Free Shipping" message uses the same amount.
