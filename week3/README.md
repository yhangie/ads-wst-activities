# Tita's Gulayan

A static HTML5 project for the **Semantic HTML and Form Validation** lab. The project introduces Tita's Gulayan, displays its products and prices, and provides a food order form.

## Project Files

| File | Purpose |
| `index.html` | Main page with the stall overview, menu, business story, and visitor information |
| `order.html` | Food order form |
| `img/samplepic.jpg` | Sample product image used in the food gallery |
| `README.md` | Project documentation |

## Main Page

The main page demonstrates these HTML5 semantic elements:

- `header` - Page title and main navigation
- `nav` - Links to the page sections
- `main` - Primary page content
- `article` - About and business story topics
- `section` - Food highlights and story highlights
- `figure` and `figcaption` - Product cards and descriptions
- `table` - Food names and prices
- `aside` - Visitor reminder
- `footer` - Educational-use notice

The page also includes:

- A "Skip to main content" accessibility link
- Descriptive alternative text for images
- Accessible navigation labels
- Internal navigation links
- A semantic date using the `time` element

## Order Form

Open `order.html` to view the food order form. It uses the GET method and submits entered values to the page URL.

| Field | HTML validation |
| Full Name | Required; 2–120 characters |
| Email Address | Required; valid email format |
| Phone Number | Required; 11 digits starting with `09` |
| Gulay per Kilo | Required radio choice: 1 Kilo or 2 Kilo |
| Pickup Time | Required select choice |
| Special Requests | Optional textarea |

The submit button uses `type="submit"` and is labeled **Place Order**.

## Running the Project

1. Open `index.html` in a web browser.
2. Use the navigation links to move between sections.
3. Open `order.html` to access the order form.

No build process or external dependencies are required.

## Validation Experiments

The lab exercises client-side validation by modifying the page in browser developer tools:

1. Remove a `required` attribute and observe that submission is no longer blocked.
2. Add `novalidate` to the form to disable browser validation.
3. Remove an input `name` attribute and submit; that field will be excluded from the URL.
4. Leave optional or unchecked inputs empty and observe that they are not included in the GET query string.
5. Inspect how duplicate IDs affect anchor navigation.
6. Compare image accessibility with missing `alt` text and `alt=""`.