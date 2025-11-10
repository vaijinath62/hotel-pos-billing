<?php $this->load->view('common/header'); ?>

<style>
    :root {
        --primary: #0891b2;
        --primary-dark: #0e7490;
        --primary-light: #06b6d4;
        --orange: #ff6b35;
        --orange-dark: #e55a2b;
        --olive: #8b9a46;
        --text: #ffffff;
        --text-light: #e0e0e0;
        --border: #e2e8f0;
        --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        --shadow-lg: 0 20px 25px rgba(0, 0, 0, 0.15);
    }

    body {
        background: #f8fafc !important;
        padding: 20px 0;
    }

    .page-header {
        display: none;
    }

    /* QR Code Section */
    .qr-code-section {
        text-align: center;
        margin-bottom: 30px;
        padding: 30px;
        background: #ffffff;
        border-radius: 15px;
        box-shadow: var(--shadow);
        max-width: 1400px;
        margin-left: auto;
        margin-right: auto;
        margin-bottom: 30px;
    }

    .qr-code-title {
        font-size: 20px;
        font-weight: 700;
        color: var(--text);
        margin-bottom: 15px;
        color: #1e293b;
    }

    .qr-code-wrapper {
        display: inline-block;
        padding: 20px;
        background: #ffffff;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .qr-code-wrapper img {
        display: block;
        max-width: 250px;
        height: auto;
    }

    .qr-code-instruction {
        margin-top: 15px;
        font-size: 14px;
        color: #64748b;
        font-weight: 500;
    }

    .qr-code-actions {
        margin-top: 20px;
        display: flex;
        justify-content: center;
        gap: 10px;
    }

    .qr-download-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        background: var(--primary);
        color: #ffffff;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .qr-download-btn:hover {
        background: var(--primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(8, 145, 178, 0.3);
        color: #ffffff;
        text-decoration: none;
    }

    .qr-download-btn i {
        font-size: 16px;
    }

    /* Menu Card Image Upload Section */
    .menu-image-upload-section {
        background: #ffffff;
        border-radius: 15px;
        box-shadow: var(--shadow);
        max-width: 1400px;
        margin: 0 auto 30px;
        padding: 30px;
    }

    .upload-section-title {
        font-size: 20px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .upload-form {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .upload-input-wrapper {
        display: flex;
        gap: 10px;
        align-items: flex-end;
    }

    .file-input-wrapper {
        flex: 1;
    }

    .file-input-wrapper input[type="file"] {
        width: 100%;
        padding: 10px;
        border: 2px dashed var(--border);
        border-radius: 8px;
        background: #f8fafc;
        cursor: pointer;
    }

    .upload-btn {
        padding: 10px 25px;
        background: var(--primary);
        color: #ffffff;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        white-space: nowrap;
    }

    .upload-btn:hover {
        background: var(--primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(8, 145, 178, 0.3);
    }

    .uploaded-images {
        margin-top: 30px;
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 20px;
    }

    .image-item {
        position: relative;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .image-item img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        display: block;
    }

    .image-item-actions {
        position: absolute;
        top: 10px;
        right: 10px;
        display: flex;
        gap: 5px;
    }

    .delete-image-btn {
        background: rgba(220, 38, 38, 0.9);
        color: #ffffff;
        border: none;
        border-radius: 50%;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .delete-image-btn:hover {
        background: rgba(220, 38, 38, 1);
        transform: scale(1.1);
    }

    .image-order-input {
        position: absolute;
        bottom: 10px;
        left: 10px;
        width: 60px;
        padding: 5px;
        border: 1px solid var(--border);
        border-radius: 4px;
        font-size: 12px;
    }

    .message {
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 15px;
        font-size: 14px;
    }

    .message.success {
        background: #d1fae5;
        color: #065f46;
        border: 1px solid #6ee7b7;
    }

    .message.error {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fca5a5;
    }

    /* Menu Card Container with Wooden Background */
    .menu-card-container {
        background: linear-gradient(135deg, #2c1810 0%, #1a1208 50%, #2c1810 100%);
        background-image: 
            repeating-linear-gradient(45deg, transparent, transparent 10px, rgba(0,0,0,0.1) 10px, rgba(0,0,0,0.1) 20px),
            url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><rect width="100" height="100" fill="%231a1208"/><path d="M0 0L100 100M100 0L0 100" stroke="%23332a1f" stroke-width="0.5"/></svg>');
        border-radius: 0;
        padding: 60px 50px;
        border: none;
        max-width: 1400px;
        margin: 0 auto;
        position: relative;
        overflow: hidden;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
    }

    /* Decorative Elements */
    .menu-card-container::before,
    .menu-card-container::after {
        content: '';
        position: absolute;
        width: 200px;
        height: 200px;
        border: 2px solid rgba(255, 255, 255, 0.1);
        border-radius: 50%;
    }

    .menu-card-container::before {
        top: -100px;
        right: -100px;
        transform: rotate(45deg);
    }

    .menu-card-container::after {
        bottom: -100px;
        left: -100px;
        transform: rotate(-45deg);
    }


    /* Title Section */
    .menu-title-section {
        text-align: center;
        margin-bottom: 50px;
        position: relative;
        z-index: 2;
    }

    .menu-title-main {
        font-family: 'Georgia', 'Times New Roman', serif;
        font-size: 48px;
        font-weight: 400;
        color: var(--orange);
        font-style: italic;
        margin: 0;
        letter-spacing: 2px;
        text-transform: none;
    }

    .menu-title-sub {
        font-family: 'Arial', 'Helvetica', sans-serif;
        font-size: 64px;
        font-weight: 900;
        color: var(--text);
        margin: 10px 0 0 0;
        letter-spacing: 3px;
        text-transform: uppercase;
    }

    /* Two Column Layout */
    .menu-columns {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 60px;
        position: relative;
        z-index: 2;
    }

    /* Category Section */
    .category-section {
        position: relative;
    }

    .category-header {
        margin-bottom: 30px;
        padding-left: 20px;
        border-left: 4px solid var(--orange);
    }

    .category-header h2 {
        font-family: 'Arial', 'Helvetica', sans-serif;
        font-size: 28px;
        font-weight: 600;
        color: var(--text);
        margin: 0;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    /* Menu Item */
    .menu-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 0;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        position: relative;
    }

    .menu-item:last-child {
        border-bottom: none;
    }

    .menu-item-left {
        flex: 1;
        padding-right: 20px;
    }

    .menu-item-name {
        font-family: 'Arial', 'Helvetica', sans-serif;
        font-size: 18px;
        font-weight: 400;
        color: var(--text);
        margin: 0;
        line-height: 1.4;
    }

    .menu-item-right {
        min-width: 80px;
    }

    .menu-price {
        font-family: 'Arial', 'Helvetica', sans-serif;
        font-size: 16px;
        font-weight: 700;
        color: var(--text);
        margin: 0;
        padding: 8px 15px;
        border-radius: 4px;
        text-align: center;
        white-space: nowrap;
    }

    /* Color coding for categories */
    .category-section[data-category="food"] .menu-price {
        background: var(--olive);
    }

    .category-section[data-category="drink"] .menu-price {
        background: var(--orange);
    }

    .category-section[data-category="other"] .menu-price {
        background: var(--orange);
    }



    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 80px 20px;
        color: var(--text);
    }

    .empty-state i {
        font-size: 72px;
        color: var(--text-light);
        margin-bottom: 20px;
        opacity: 0.5;
    }

    .empty-state h3 {
        color: var(--text);
        font-weight: 600;
        margin-bottom: 10px;
        font-size: 24px;
    }

    .empty-state p {
        color: var(--text-light);
        font-size: 16px;
    }

    /* Responsive */
    @media (max-width: 992px) {
        .menu-columns {
            grid-template-columns: 1fr;
            gap: 40px;
        }

        .menu-card-container {
            padding: 40px 30px;
        }

        .menu-title-main {
            font-size: 36px;
        }

        .menu-title-sub {
            font-size: 48px;
        }
    }

    @media print {
        body {
            background: #ffffff !important;
        }
        
        .menu-card-container {
            background: #ffffff;
            color: #000000;
            box-shadow: none;
        }
        
        .menu-title-main {
            color: var(--orange);
        }
        
        .menu-title-sub {
            color: #000000;
        }
        
        .menu-item-name {
            color: #000000;
        }
    }
</style>

<!-- QR Code Section -->
<div class="qr-code-section">
    <h3 class="qr-code-title"><i class="fa-solid fa-qrcode"></i> Scan QR Code to View Menu</h3>
    <div class="qr-code-wrapper">
        <?php 
        // Use clean route that doesn't expose controller/method
        // site_url() automatically includes index.php if configured
        $public_url = isset($public_url) ? $public_url : site_url('menu');
        $encoded_url = urlencode($public_url);
        $qr_code_url = "https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=" . $encoded_url;
        ?>
        <img id="qrCodeImage" src="<?php echo $qr_code_url; ?>" alt="Menu QR Code" />
    </div>
    <p class="qr-code-instruction">Scan this QR code with your phone to view the menu</p>
    <div class="qr-code-actions">
        <a href="#" class="qr-download-btn" id="downloadQRBtn" onclick="downloadQRCode(event);">
            <i class="fa-solid fa-download"></i>
            Download QR Code
        </a>
    </div>
</div>

<!-- Menu Card Image Upload Section -->
<div class="menu-image-upload-section">
    <h3 class="upload-section-title">
        <i class="fa-solid fa-images"></i> Upload Menu Card Images
    </h3>
    
    <?php if ($this->session->flashdata('success')): ?>
        <div class="message success">
            <i class="fa-solid fa-check-circle"></i> <?php echo $this->session->flashdata('success'); ?>
        </div>
    <?php endif; ?>
    
    <?php if ($this->session->flashdata('error')): ?>
        <div class="message error">
            <i class="fa-solid fa-exclamation-circle"></i> <?php echo $this->session->flashdata('error'); ?>
        </div>
    <?php endif; ?>
    
    <form action="<?php echo site_url('home/upload_menu_card_image'); ?>" method="post" enctype="multipart/form-data" class="upload-form">
        <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
        <div class="upload-input-wrapper">
            <div class="file-input-wrapper">
                <input type="file" name="menu_card_image" id="menuCardImage" accept="image/jpeg,image/jpg,image/png,image/gif,image/webp" required>
                <small style="display: block; margin-top: 5px; color: #64748b; font-size: 12px;">
                    Allowed formats: JPG, PNG, GIF, WEBP | Max size: 10MB
                </small>
            </div>
            <button type="submit" class="upload-btn">
                <i class="fa-solid fa-upload"></i> Upload Image
            </button>
        </div>
    </form>
    
    <?php if (isset($menu_card_images) && !empty($menu_card_images)): ?>
        <div class="uploaded-images">
            <?php foreach ($menu_card_images as $image): ?>
                <div class="image-item">
                    <img src="<?php echo base_url('uploads/menu_cards/' . $image['image_name']); ?>" alt="Menu Card Image">
                    <div class="image-item-actions">
                        <button class="delete-image-btn" onclick="deleteImage(<?php echo $image['id']; ?>)" title="Delete Image">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </div>
                    <input type="number" class="image-order-input" value="<?php echo $image['display_order']; ?>" 
                           onchange="updateImageOrder(<?php echo $image['id']; ?>, this.value)" 
                           placeholder="Order" min="1">
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p style="text-align: center; color: #64748b; margin-top: 20px;">
            <i class="fa-solid fa-info-circle"></i> No menu card images uploaded yet. Upload images to display them when customers scan the QR code.
        </p>
    <?php endif; ?>
</div>


<?php $this->load->view('common/footer'); ?>

<script>
function downloadQRCode(event) {
    event.preventDefault();
    
    const qrImage = document.getElementById('qrCodeImage');
    const qrUrl = qrImage.src;
    
    // Try to fetch the image as a blob to handle CORS
    fetch(qrUrl)
        .then(response => response.blob())
        .then(blob => {
            // Create object URL from blob
            const blobUrl = window.URL.createObjectURL(blob);
            
            // Create download link
            const link = document.createElement('a');
            link.href = blobUrl;
            link.download = 'menu-qr-code.png';
            
            // Append, click, and remove
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            
            // Clean up the object URL
            window.URL.revokeObjectURL(blobUrl);
        })
        .catch(error => {
            // Fallback: if fetch fails (CORS issue), try direct download
            console.log('Fetch failed, trying direct download:', error);
            const link = document.createElement('a');
            link.href = qrUrl;
            link.download = 'menu-qr-code.png';
            link.target = '_blank';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            
            // Also open in new tab as backup
            setTimeout(function() {
                window.open(qrUrl, '_blank');
            }, 100);
        });
    }

    function deleteImage(imageId) {
        if (confirm('Are you sure you want to delete this image?')) {
            window.location.href = '<?php echo site_url("home/delete_menu_card_image/"); ?>' + imageId;
        }
    }

    function updateImageOrder(imageId, order) {
        fetch('<?php echo site_url("home/update_menu_card_image_order"); ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'image_id=' + imageId + '&display_order=' + order
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Failed to update order: ' + (data.message || 'Unknown error'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while updating the order');
        });
    }
</script>
