# POS product actions and read-only detail modal

- Product cards on POS now expose a more visible Add to Cart button with sufficient hit area.
- The catalog grid keeps complete product cards and actions within its scroll area; each card uses consistent sizing.
- Product detail links from POS include `context=pos`, which forces the shared detail view into read-only mode even when an administrator opens the POS screen.
- Edit Product remains available only when detail is opened from the Admin product-management route.
- No database schema, environment file, dependencies, or transaction logic was changed.
