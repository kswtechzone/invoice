<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Professional Invoice Generator</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container no-print">
        <header>
            <h1>Invoice Generator</h1>
            <div class="actions">
                <button type="submit" form="invoice-form" class="btn btn-primary">Generate & Print</button>
            </div>
        </header>

        <form id="invoice-form" action="generate.php" method="POST">
            <div class="grid">
                <!-- Business Details -->
                <div class="card">
                    <h2>Your Business</h2>
                    <p style="color: var(--text-muted); margin-bottom: 1.5rem; font-size: 0.875rem;">Enter your company details as they should appear on the invoice.</p>
                    
                    <div class="form-group">
                        <label for="biz_name">Business Name</label>
                        <input type="text" id="biz_name" name="biz_name" placeholder="Acme Corp" required>
                    </div>
                    <div class="form-group">
                        <label for="biz_address">Address</label>
                        <textarea id="biz_address" name="biz_address" rows="3" placeholder="123 Business Way, City, Country" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="biz_phone">Phone Number</label>
                        <input type="text" id="biz_phone" name="biz_phone" placeholder="+1 (555) 000-0000">
                    </div>
                    <div class="form-group">
                        <label for="biz_email">Email Address</label>
                        <input type="email" id="biz_email" name="biz_email" placeholder="contact@acme.com">
                    </div>
                </div>

                <!-- Client Details -->
                <div class="card">
                    <h2>Bill To</h2>
                    <p style="color: var(--text-muted); margin-bottom: 1.5rem; font-size: 0.875rem;">Enter the recipient's details.</p>
                    
                    <div class="form-group">
                        <label for="client_name">Client Name</label>
                        <input type="text" id="client_name" name="client_name" placeholder="John Doe" required>
                    </div>
                    <div class="form-group">
                        <label for="client_address">Client Address</label>
                        <textarea id="client_address" name="client_address" rows="3" placeholder="456 Client St, Town, Country" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="client_email">Client Email</label>
                        <input type="email" id="client_email" name="client_email" placeholder="john@example.com">
                    </div>
                    <div class="form-group">
                        <label for="invoice_number">Invoice #</label>
                        <input type="text" id="invoice_number" name="invoice_number" value="INV-<?php echo date('Ymd'); ?>-01">
                    </div>
                </div>
            </div>

            <!-- Items Table -->
            <div class="card">
                <h2>Invoice Items</h2>
                <div class="items-container">
                    <table class="items-table" id="items-table">
                        <thead>
                            <tr>
                                <th style="width: 40%;">Description</th>
                                <th style="width: 10%;">Qty</th>
                                <th style="width: 15%;">Unit Price</th>
                                <th style="width: 10%;">Tax %</th>
                                <th style="width: 15%;">Total</th>
                                <th style="width: 10%;"></th>
                            </tr>
                        </thead>
                        <tbody id="items-body">
                            <tr class="item-row">
                                <td><input type="text" name="items[0][desc]" placeholder="Item description" required></td>
                                <td><input type="number" name="items[0][qty]" value="1" min="1" class="qty-input"></td>
                                <td><input type="number" name="items[0][price]" value="0.00" step="0.01" class="price-input"></td>
                                <td><input type="number" name="items[0][tax]" value="0" min="0" max="100" class="tax-input"></td>
                                <td><span class="row-total">0.00</span></td>
                                <td></td>
                            </tr>
                        </tbody>
                    </table>
                    <button type="button" id="add-item" class="btn" style="margin-top: 1rem; background: #f1f5f9; color: #475569;">+ Add Item</button>
                </div>

                <div class="totals">
                    <div class="total-row">
                        <span>Subtotal:</span>
                        <span id="subtotal">0.00</span>
                    </div>
                    <div class="total-row">
                        <span>Total Tax:</span>
                        <span id="total-tax">0.00</span>
                    </div>
                    <div class="total-row grand-total">
                        <span>Grand Total:</span>
                        <span id="grand-total">0.00</span>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script src="script.js"></script>
</body>
</html>
