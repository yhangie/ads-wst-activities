titas-gulayan/
├── setup.sql          # Creates titas_gulayan database, tables, and sample data
├── db.php             # PDO database connection (utf8mb4, exceptions, no emulated prepares)
├── auth.php           # Session guard + HTML escaping helper e()
├── login.php          # Staff login (password_verify + session_regenerate_id)
├── logout.php         # POST-only session logout
├── header.php         # Shared navigation & layout header
├── footer.php         # Shared layout footer
├── index.php          # Dashboard summary + quick stats
├── produce.php        # Add, edit stock/price, and list produce items
├── customers.php      # Register and list customers
└── orders.php         # Create multi-item orders (with PDO transaction) & view order history