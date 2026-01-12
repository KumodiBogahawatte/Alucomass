# Alucomass Dynamic Product Website

This project is a fully dynamic product management system for the Alucomass website. All product and category content is managed from the admin panel—no need to edit PHP files for updates!

## Features

- Dynamic categories and products (managed via admin panel)
- Product galleries, specifications, and variants (sub-products)
- Featured products and display ordering
- Responsive, SEO-friendly design
- Related products and automatic menu updates

## Getting Started

1. **Import the database**  
   Run `db.sql` in phpMyAdmin.

2. **Admin Login**  
   Visit `/admin`  
   Default credentials: `admin/admin123`

3. **Create Directories**  
   Visit `/admin/create_directories.php` once.

4. **Add Categories & Products**  
   Use the admin panel to add categories and products.  
   Categories appear in the menu automatically.

5. **Check the Website**  
   Visit the main site. Products and categories display dynamically.

## URL Structure

- Category: `category.php?slug=your-category-slug`
- Product: `product.php?slug=your-product-slug`

## Example Workflow

1. Add a category (e.g., "Aluminum Fabrications")
2. Add products to that category
3. Menu and product pages update automatically

## Notes

- Old static product pages can be deleted (see `DYNAMIC_SYSTEM_GUIDE.md`)
- All content is managed from the admin panel

## More Info

See `DYNAMIC_SYSTEM_GUIDE.md` for a detailed walkthrough.
