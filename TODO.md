# Fix Dompdf CSS Error for Asset Label PDF

## Issue
Dompdf does not support modern CSS properties like `box-sizing`, `flex-direction`, `justify-content`, `align-items` used in `resources/views/admin/asset-label-pdf.blade.php`.

## Steps to Fix
- [ ] Replace flexbox layout with table-based layout in `resources/views/admin/asset-label-pdf.blade.php`
- [ ] Remove unsupported CSS properties (`box-sizing`, `display: flex`, `flex-direction`, `justify-content`, `align-items`)
- [ ] Use dompdf-compatible CSS for centering (e.g., tables or margins)
- [x] Test the PDF generation for `/admin/data-aset/2/print-label`
