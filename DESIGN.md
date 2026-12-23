# Food Security Millers design lock

antislop active: during (session override).

This is a mill site for households, farmers, shops, and partners in Kenya. The live WordPress brand stays. The rebuild is photographic, high-contrast, and easy to scan on a phone.

## Palette

Locked from the live site. Do not invent a new palette.

| Token | Hex | Use |
| --- | --- | --- |
| mill | `#274923` | Footer, deep surfaces, hero overlay |
| brand | `#097139` | Nav links, headings, primary green |
| gold | `#E3A81E` | Our Partners button, Home active, key CTAs |
| highlight | `#FEC42D` | Hover on gold, small highlights |
| ink | `#333333` | Body text |
| paper | `#FFFFFF` | Header, cards, forms |
| ground | `#F8F6F4` | Page background |

Gold is the accent. Use it for active Home and order actions. Do not wash every section in gold.

## Type

- Headings: Libre Franklin, 600 to 700. Large enough to read over mill photos.
- Body and nav: Source Sans 3, 400 to 600. Body is 16px minimum, 18px on large screens.
- Sentence case for interface copy. Product names stay as branded: Manna Gold, Manna Premium, Manna Mifugo.

## Layout

Mobile first. Phone is the default. Tablet, laptop, and desktop add columns.

Navbar items stay exactly:

- Logo
- Home
- About Us
- Products, with Maize Flour and Animal Feeds
- Partnership
- Media Centre
- Contact Us
- Phone number with opening hours (wide screens and the phone menu)
- Dark green Our Partners button with a round arrow

The navbar is a floating white rounded bar that sits over the home hero.

Home is gold when active. Other nav items stay brand green. Products dropdown: Maize Flour is the gold row on hover or active. Animal Feeds is white with green text.

Footer on phone is an accordion: Follow us, Quick links, Our Brands, Contact us. Desktop keeps four columns because those four groups already exist on the live site.

## Pages

Home is a mill landing: photo slider hero (three slides, no arrows or dots), who we are, real pack shots, why choose us with real badges, partnership form, FAQs, real testimonials.

Maize Flour and Animal Feeds are catalog pages with pack photography, properties, nutrition, uses, and pack sizes. They are not reused card grids.

## Motion

Short micro-animations only: nav underline, Products dropdown, button hover, FAQ open, footer accordion, and one hero entrance. Honor `prefers-reduced-motion`.

## Icons

Contact and social icons come from IconScout free assets, stored in `public/icons`. Recolor with CSS. Do not mix in a second icon library.

## Copy rules

Keep live claims, contacts, and testimonials. Clean typos and placeholder leadership contacts. Do not invent outlets, jobs, YouTube URLs, or social profiles. User-facing copy does not use em dashes, en dashes, or spaced hyphens as punctuation.
