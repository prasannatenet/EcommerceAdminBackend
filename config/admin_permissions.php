<?php

return [
    'products' => ['label' => 'Products & inventory', 'description' => 'Product catalog, drafts, reviews, stock and inventory movements.', 'routes' => ['products.', 'inventory.']],
    'catalog' => ['label' => 'Categories & catalog setup', 'description' => 'Categories, attributes, tags and brands.', 'routes' => ['categories.', 'attributes.', 'tags.', 'brands.']],
    'orders' => ['label' => 'Orders & fulfillment', 'description' => 'Orders, invoices, shipments, delivery partners, returns, refunds, transactions and abandoned carts.', 'routes' => ['orders.', 'shipments.', 'delivery-partners.', 'return-requests.', 'refunds.', 'transactions.', 'abandoned-cart.']],
    'customers' => ['label' => 'Customers', 'description' => 'Customer records, profiles and account status.', 'routes' => ['customers.']],
    'marketing' => ['label' => 'Marketing & website content', 'description' => 'Coupons, combo offers, sliders, FAQs, testimonials, affiliate marketing and sellers.', 'routes' => ['coupons.', 'combos.', 'sliders.', 'faqs.', 'testimonials.', 'affiliate-marketing.', 'sellers.']],
    'payments' => ['label' => 'Payment methods', 'description' => 'Payment provider settings and availability.', 'routes' => ['payment-methods.']],
    'reports' => ['label' => 'Sales reports', 'description' => 'Sales and analytics pages.', 'routes' => ['sales-reports.']],
    'email' => ['label' => 'Email', 'description' => 'Email settings and test messages.', 'routes' => ['email.']],
    'whatsapp' => ['label' => 'WhatsApp', 'description' => 'Customer OTP integration settings.', 'routes' => ['whatsapp.']],
    'settings' => ['label' => 'Shop settings', 'description' => 'Store details, branding and shop configuration.', 'routes' => ['settings.shop']],
];
