<?php
$page_title = 'Menu Management';
$current_page = 'menu';
include 'config.php';

// Cloudinary configuration
$cloud_name = 'dz13c7mca';
$upload_preset = 'anni-cloud';

// Create uploads directory for backup (optional)
$upload_dir = 'uploads/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

// Handle form submissions
if ($_POST && verify_csrf_token($_POST['csrf'] ?? '')) {
    $vendor_id = (int)($_POST['vendor_id'] ?? 1);
    $name = sanitize_input($_POST['name']);
    $price = (float)$_POST['price'];
    $desc = sanitize_input($_POST['description']);
    $quantity = (int)($_POST['quantity'] ?? 0);
    $total_price = $price * $quantity;
    $min_stock_level = (int)($_POST['min_stock_level'] ?? 5);
    $category = sanitize_input($_POST['category'] ?? '');
    
    // Stock status calculation
    $stock_status = 'out_of_stock';
    if ($quantity > $min_stock_level) {
        $stock_status = 'in_stock';
    } elseif ($quantity > 0 && $quantity <= $min_stock_level) {
        $stock_status = 'low_stock';
    }
    
    $image_gallery = $_POST['image_gallery'] ?? '[]';
    
    if (isset($_POST['add'])) {
        $stmt = $conn->prepare("INSERT INTO menu_items (food_name, price, description, quantity, total_price, min_stock_level, stock_status, category, image_gallery, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())");
        $stmt->bind_param("sdsiissss", $name, $price, $desc, $quantity, $total_price, $min_stock_level, $stock_status, $category, $image_gallery);
        $stmt->execute();
        $_SESSION['success'] = "Menu item added successfully!";
    } elseif (isset($_POST['update'])) {
        $id = (int)$_POST['id'];
        $stmt = $conn->prepare("UPDATE menu_items SET food_name=?, price=?, description=?, quantity=?, total_price=?, min_stock_level=?, stock_status=?, category=?, image_gallery=?, updated_at=NOW() WHERE id=?");
        $stmt->bind_param("sdsiissssi", $name, $price, $desc, $quantity, $total_price, $min_stock_level, $stock_status, $category, $image_gallery, $id);
        $stmt->execute();
        $_SESSION['success'] = "Menu item updated successfully!";
    } elseif (isset($_POST['delete'])) {
        $id = (int)$_POST['id'];
        $conn->query("DELETE FROM menu_items WHERE id = $id");
        $_SESSION['success'] = "Menu item deleted successfully!";
    }
    
    header("Location: menu.php");
    exit();
}

// Get menu items with category filter
$category_filter = $_GET['category'] ?? '';
$search = $_GET['search'] ?? '';
$stock_filter = $_GET['stock_status'] ?? '';

$where_conditions = [];
$params = [];
$types = "";

if ($category_filter) {
    $where_conditions[] = "category = ?";
    $params[] = $category_filter;
    $types .= "s";
}
if ($search) {
    $where_conditions[] = "(food_name LIKE ? OR description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $types .= "ss";
}
if ($stock_filter) {
    $where_conditions[] = "stock_status = ?";
    $params[] = $stock_filter;
    $types .= "s";
}

$where_clause = !empty($where_conditions) ? "WHERE " . implode(" AND ", $where_conditions) : "";
$query = "SELECT * FROM menu_items $where_clause ORDER BY id DESC";
$stmt = $conn->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$menu_items = $stmt->get_result();

// Get unique categories for filter
$categories_result = $conn->query("SELECT DISTINCT category FROM menu_items WHERE category IS NOT NULL AND category != ''");
$categories = [];
while ($row = $categories_result->fetch_assoc()) {
    $categories[] = $row['category'];
}
?>

<?php include 'header.php'; ?>

<style>
    /* Modern Menu Management Styles */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    
    .image-upload-area {
        border: 2px dashed #dee2e6;
        border-radius: 10px;
        padding: 20px;
        text-align: center;
        background: #f8f9fa;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .image-upload-area.drag-over {
        border-color: #ff4757;
        background: #fff5f5;
    }
    
    .image-gallery-preview {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
        gap: 15px;
        margin-top: 15px;
    }
    
    .gallery-item {
        position: relative;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        background: #fff;
    }
    
    .gallery-item img {
        width: 100%;
        height: 120px;
        object-fit: cover;
    }
    
    .gallery-item .image-actions {
        position: absolute;
        top: 5px;
        right: 5px;
        display: flex;
        gap: 5px;
    }
    
    .gallery-item .image-actions button {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        border: none;
        background: rgba(0,0,0,0.7);
        color: white;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .gallery-item .image-actions button:hover {
        background: #ff4757;
        transform: scale(1.1);
    }
    
    .gallery-item .primary-badge {
        position: absolute;
        bottom: 5px;
        left: 5px;
        background: #ff4757;
        color: white;
        padding: 2px 8px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: bold;
    }
    
    .stock-badge {
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }
    
    .stock-in-stock {
        background: #d4edda;
        color: #155724;
    }
    
    .stock-low-stock {
        background: #fff3cd;
        color: #856404;
    }
    
    .stock-out-of-stock {
        background: #f8d7da;
        color: #721c24;
    }
    
    .category-badge {
        background: #e9ecef;
        color: #495057;
        padding: 4px 8px;
        border-radius: 5px;
        font-size: 11px;
        font-weight: 500;
        display: inline-block;
    }
    
    .modal-xl {
        max-width: 1200px;
    }
    
    .filter-section {
        background: white;
        padding: 20px;
        border-radius: 15px;
        margin-bottom: 20px;
        box-shadow: 0 0 20px rgba(0,0,0,0.05);
    }
    
    /* Enhanced Product Card Styles */
    .menu-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border: none;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 0 20px rgba(0,0,0,0.08);
        background: white;
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    
    .menu-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.15);
    }
    
    /* Image Carousel/Slider */
    .card-image-carousel {
        position: relative;
        width: 100%;
        background: #f8f9fa;
        overflow: hidden;
    }
    
    .carousel-container {
        position: relative;
        width: 100%;
        height: 280px;
        overflow-x: auto;
        overflow-y: hidden;
        scroll-snap-type: x mandatory;
        scroll-behavior: smooth;
        display: flex;
        scrollbar-width: thin;
        scrollbar-color: #ff4757 #f1f1f1;
    }
    
    .carousel-container::-webkit-scrollbar {
        height: 8px;
    }
    
    .carousel-container::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }
    
    .carousel-container::-webkit-scrollbar-thumb {
        background: #ff4757;
        border-radius: 10px;
    }
    
    .carousel-container::-webkit-scrollbar-thumb:hover {
        background: #ff6b81;
    }
    
    .carousel-slide {
        flex: 0 0 100%;
        scroll-snap-align: start;
        height: 280px;
        position: relative;
    }
    
    .carousel-slide img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .carousel-nav {
        position: absolute;
        bottom: 10px;
        right: 10px;
        display: flex;
        gap: 8px;
        z-index: 10;
    }
    
    .carousel-nav-btn {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        background: rgba(0,0,0,0.6);
        color: white;
        border: none;
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
    }
    
    .carousel-nav-btn:hover {
        background: #ff4757;
        transform: scale(1.05);
    }
    
    .image-counter {
        position: absolute;
        bottom: 10px;
        left: 10px;
        background: rgba(0,0,0,0.6);
        color: white;
        padding: 4px 8px;
        border-radius: 20px;
        font-size: 11px;
        z-index: 10;
    }
    
    .menu-card-body {
        padding: 20px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }
    
    .menu-price {
        font-size: 26px;
        font-weight: bold;
        color: #ff4757;
    }
    
    .menu-description {
        color: #6c757d;
        font-size: 14px;
        line-height: 1.5;
        margin: 10px 0;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    .btn-upload-cloudinary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .btn-upload-cloudinary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    }
    
    .upload-progress {
        display: none;
        margin-top: 10px;
    }
    
    .upload-progress.active {
        display: block;
    }
    
    /* Responsive Grid */
    .menu-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
        gap: 30px;
    }
    
    @media (max-width: 1200px) {
        .menu-grid {
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        }
    }
    
    @media (max-width: 768px) {
        .menu-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }
        
        .carousel-container {
            height: 250px;
        }
        
        .carousel-slide {
            height: 250px;
        }
        
        .menu-price {
            font-size: 22px;
        }
        
        .filter-section .row {
            gap: 10px;
        }
        
        .filter-section .col-md-2 .btn {
            margin-top: 0;
        }
    }
    
    @media (max-width: 480px) {
        .carousel-container {
            height: 220px;
        }
        
        .carousel-slide {
            height: 220px;
        }
        
        .menu-card-body {
            padding: 15px;
        }
    }
    
    .action-buttons {
        display: flex;
        gap: 8px;
        margin-top: auto;
    }
    
    .stock-info {
        background: #f8f9fa;
        padding: 8px 12px;
        border-radius: 10px;
        margin: 10px 0;
    }
</style>

<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h2><i class="fas fa-utensils me-2"></i>Menu Management</h2>
                    <p class="text-muted mb-0">Manage your restaurant menu items with multiple images</p>
                </div>
                <button class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#addItemModal">
                    <i class="fas fa-plus me-2"></i>Add New Item
                </button>
            </div>
        </div>
    </div>
    
    <!-- Filter Section -->
    <div class="filter-section">
        <form method="GET" action="" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Search</label>
                <input type="text" name="search" class="form-control" placeholder="Search by name or description..." value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Category</label>
                <select name="category" class="form-select">
                    <option value="">All Categories</option>
                    <?php foreach($categories as $cat): ?>
                        <option value="<?php echo htmlspecialchars($cat); ?>" <?php echo $category_filter == $cat ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Stock Status</label>
                <select name="stock_status" class="form-select">
                    <option value="">All Status</option>
                    <option value="in_stock" <?php echo $stock_filter == 'in_stock' ? 'selected' : ''; ?>>In Stock</option>
                    <option value="low_stock" <?php echo $stock_filter == 'low_stock' ? 'selected' : ''; ?>>Low Stock</option>
                    <option value="out_of_stock" <?php echo $stock_filter == 'out_of_stock' ? 'selected' : ''; ?>>Out of Stock</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">&nbsp;</label>
                <button type="submit" class="btn btn-primary w-100" style="
                font-size: 16px;">
                    <i class="fas fa-filter me-2"></i>Apply_Filters
                </button>
            </div>
        </form>
    </div>
    
    <!-- Menu Items Grid -->
    <div class="menu-grid">
        <?php if ($menu_items && $menu_items->num_rows > 0): ?>
            <?php while ($item = $menu_items->fetch_assoc()): ?>
                <div class="menu-card">
                    <?php 
                    $images = json_decode($item['image_gallery'], true);
                    if (empty($images)) {
                        $images = ['https://via.placeholder.com/600x400?text=No+Image'];
                    }
                    $image_count = count($images);
                    ?>
                    
                    <!-- Image Carousel -->
                    <div class="card-image-carousel">
                        <div class="carousel-container" id="carousel-<?php echo $item['id']; ?>">
                            <?php foreach($images as $index => $image): ?>
                                <div class="carousel-slide">
                                    <img src="<?php echo htmlspecialchars($image); ?>" alt="<?php echo htmlspecialchars($item['food_name']); ?> - Image <?php echo $index + 1; ?>">
                                </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <?php if ($image_count > 1): ?>
                            <div class="carousel-nav">
                                <button class="carousel-nav-btn" onclick="scrollCarousel('carousel-<?php echo $item['id']; ?>', -1)">
                                    <i class="fas fa-chevron-left"></i>
                                </button>
                                <button class="carousel-nav-btn" onclick="scrollCarousel('carousel-<?php echo $item['id']; ?>', 1)">
                                    <i class="fas fa-chevron-right"></i>
                                </button>
                            </div>
                            <div class="image-counter">
                                <span id="counter-<?php echo $item['id']; ?>">1</span> / <?php echo $image_count; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="menu-card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title mb-0"><?php echo htmlspecialchars($item['food_name']); ?></h5>
                            <span class="menu-price"><?php echo format_xaf($item['price']); ?></span>
                        </div>
                        
                        <p class="menu-description"><?php echo htmlspecialchars($item['description'] ?: 'No description available'); ?></p>
                        
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="category-badge">
                                <i class="fas fa-tag me-1"></i><?php echo htmlspecialchars($item['category'] ?? 'Uncategorized'); ?>
                            </span>
                            <span class="stock-badge stock-<?php echo $item['stock_status']; ?>">
                                <?php 
                                $status_text = [
                                    'in_stock' => '✓ In Stock',
                                    'low_stock' => '⚠ Low Stock',
                                    'out_of_stock' => '✗ Out of Stock'
                                ];
                                echo $status_text[$item['stock_status']] ?? $item['stock_status'];
                                ?>
                            </span>
                        </div>
                        
                        <div class="stock-info">
                            <div class="d-flex justify-content-between">
                                <small>Stock Quantity:</small>
                                <strong><?php echo $item['stock_quantity'] ?? $item['quantity']; ?> units</strong>
                            </div>
                            <div class="d-flex justify-content-between">
                                <small>Min Stock Level:</small>
                                <strong><?php echo $item['min_stock_level']; ?> units</strong>
                            </div>
                        </div>
                        
                        <div class="action-buttons">
                            <button class="btn btn-outline-primary flex-grow-1" onclick="editItem(<?php echo htmlspecialchars(json_encode($item)); ?>)">
                                <i class="fas fa-edit me-1"></i> Edit
                            </button>
                            <form method="POST" style="display:inline;" class="flex-grow-1" onsubmit="return confirm('Delete this item?');">
                                <input type="hidden" name="csrf" value="<?php echo generate_csrf_token(); ?>">
                                <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                                <button type="submit" name="delete" class="btn btn-outline-danger w-100">
                                    <i class="fas fa-trash me-1"></i> Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="fas fa-utensils fa-4x text-muted mb-3"></i>
                    <h4 class="text-muted">No menu items found</h4>
                    <p class="text-muted">Click the "Add New Item" button to create your first menu item</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Add/Edit Modal -->
<div class="modal fade" id="addItemModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-plus-circle me-2"></i>
                    <span id="modalTitle">Add New Menu Item</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="menuForm" enctype="multipart/form-data">
                <input type="hidden" name="csrf" value="<?php echo generate_csrf_token(); ?>">
                <input type="hidden" name="id" id="itemId">
                <input type="hidden" name="image_gallery" id="imageGallery" value="[]">
                
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="mb-3">Basic Information</h6>
                            <div class="mb-3">
                                <label class="form-label">Food Name *</label>
                                <input type="text" name="name" id="foodName" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Price (XAF) *</label>
                                <input type="number" name="price" id="price" step="0.01" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Category</label>
                                <input type="text" name="category" id="category" class="form-control" placeholder="e.g., Appetizers, Main Course, Desserts">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea name="description" id="description" class="form-control" rows="3"></textarea>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <h6 class="mb-3">Inventory Management</h6>
                            <div class="mb-3">
                                <label class="form-label">Quantity in Stock</label>
                                <input type="number" name="quantity" id="quantity" class="form-control" value="0">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Minimum Stock Level</label>
                                <input type="number" name="min_stock_level" id="minStockLevel" class="form-control" value="5">
                                <small class="text-muted">Alert when stock falls below this level</small>
                            </div>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <div class="row">
                        <div class="col-12">
                            <h6 class="mb-3">Product Images</h6>
                            <p class="text-muted small">Upload multiple images. First image will be the primary image.</p>
                            
                            <div id="imageUploadArea" class="image-upload-area">
                                <i class="fas fa-cloud-upload-alt fa-3x mb-3"></i>
                                <p>Drag & drop images here or click to select</p>
                                <button type="button" id="cloudinaryUploadBtn" class="btn-upload-cloudinary">
                                    <i class="fas fa-cloud-upload-alt me-2"></i>Upload to Cloudinary
                                </button>
                                <div id="uploadProgress" class="upload-progress">
                                    <div class="progress">
                                        <div class="progress-bar progress-bar-striped progress-bar-animated" style="width: 0%"></div>
                                    </div>
                                    <p class="small text-muted mt-2">Uploading...</p>
                                </div>
                            </div>
                            
                            <div id="imageGalleryPreview" class="image-gallery-preview"></div>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="add" id="submitBtn" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Save Item
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Cloudinary Widget Script -->
<script src="https://upload-widget.cloudinary.com/global/all.js" type="text/javascript"></script>
<script>
let currentImages = [];

// Carousel scrolling function
function scrollCarousel(containerId, direction) {
    const container = document.getElementById(containerId);
    const slideWidth = container.clientWidth;
    const scrollAmount = slideWidth * direction;
    container.scrollBy({ left: scrollAmount, behavior: 'smooth' });
    
    // Update counter
    setTimeout(() => {
        const scrollLeft = container.scrollLeft;
        const currentIndex = Math.round(scrollLeft / slideWidth);
        const counterId = containerId.replace('carousel-', 'counter-');
        const counter = document.getElementById(counterId);
        if (counter) {
            const totalSlides = container.children.length;
            counter.textContent = (currentIndex + 1) + ' / ' + totalSlides;
        }
    }, 300);
}

// Add scroll event listeners to update counters
document.querySelectorAll('.carousel-container').forEach(container => {
    container.addEventListener('scroll', function() {
        const slideWidth = this.clientWidth;
        const scrollLeft = this.scrollLeft;
        const currentIndex = Math.round(scrollLeft / slideWidth);
        const counterId = this.id.replace('carousel-', 'counter-');
        const counter = document.getElementById(counterId);
        if (counter) {
            const totalSlides = this.children.length;
            counter.textContent = (currentIndex + 1) + ' / ' + totalSlides;
        }
    });
});

// Initialize Cloudinary Widget
const cloudinaryWidget = cloudinary.createUploadWidget({
    cloudName: '<?php echo $cloud_name; ?>',
    uploadPreset: '<?php echo $upload_preset; ?>',
    multiple: true,
    maxFiles: 10,
    resourceType: 'image',
    cropping: true,
    showAdvancedOptions: false,
    styles: {
        palette: {
            window: "#FFFFFF",
            sourceBorder: "#e9e9e9",
            windowBorder: "#90a0b3",
            menuIcons: "#ff4757",
            textDark: "#000000",
            textLight: "#FFFFFF",
            link: "#ff4757",
            action: "#FF620C",
            inactiveTab: "#F5F6F7",
            error: "#F44235",
            inProgress: "#0078FF",
            complete: "#20B832",
            sourceBg: "#e9e9e9"
        },
        fonts: {
            default: null,
            "'Poppins', sans-serif": {
                url: "https://fonts.googleapis.com/css?family=Poppins",
                active: true
            }
        }
    }
}, (error, result) => {
    if (!error && result && result.event === "success") {
        const imageUrl = result.info.secure_url;
        currentImages.push(imageUrl);
        updateImageGallery();
        document.getElementById('uploadProgress').classList.remove('active');
    }
});

// Handle drag and drop
const dropArea = document.getElementById('imageUploadArea');
['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
    dropArea.addEventListener(eventName, preventDefaults, false);
});

function preventDefaults(e) {
    e.preventDefault();
    e.stopPropagation();
}

['dragenter', 'dragover'].forEach(eventName => {
    dropArea.addEventListener(eventName, highlight, false);
});

['dragleave', 'drop'].forEach(eventName => {
    dropArea.addEventListener(eventName, unhighlight, false);
});

function highlight(e) {
    dropArea.classList.add('drag-over');
}

function unhighlight(e) {
    dropArea.classList.remove('drag-over');
}

dropArea.addEventListener('drop', handleDrop, false);

function handleDrop(e) {
    const dt = e.dataTransfer;
    const files = dt.files;
    handleFiles(files);
}

dropArea.addEventListener('click', () => {
    cloudinaryWidget.open();
});

document.getElementById('cloudinaryUploadBtn').addEventListener('click', (e) => {
    e.stopPropagation();
    cloudinaryWidget.open();
});

function handleFiles(files) {
    const uploadProgress = document.getElementById('uploadProgress');
    uploadProgress.classList.add('active');
    
    Array.from(files).forEach(file => {
        const formData = new FormData();
        formData.append('file', file);
        formData.append('upload_preset', '<?php echo $upload_preset; ?>');
        
        fetch(`https://api.cloudinary.com/v1_1/<?php echo $cloud_name; ?>/image/upload`, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.secure_url) {
                currentImages.push(data.secure_url);
                updateImageGallery();
            }
        })
        .catch(error => {
            console.error('Error uploading:', error);
        })
        .finally(() => {
            uploadProgress.classList.remove('active');
        });
    });
}

function updateImageGallery() {
    const gallery = document.getElementById('imageGalleryPreview');
    gallery.innerHTML = '';
    
    currentImages.forEach((image, index) => {
        const item = document.createElement('div');
        item.className = 'gallery-item';
        item.innerHTML = `
            <img src="${image}" alt="Gallery image ${index + 1}">
            <div class="image-actions">
                <button onclick="moveImage(${index}, 'up')" ${index === 0 ? 'disabled' : ''}>
                    <i class="fas fa-arrow-up"></i>
                </button>
                <button onclick="moveImage(${index}, 'down')" ${index === currentImages.length - 1 ? 'disabled' : ''}>
                    <i class="fas fa-arrow-down"></i>
                </button>
                <button onclick="removeImage(${index})">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
            ${index === 0 ? '<div class="primary-badge">Primary</div>' : ''}
        `;
        gallery.appendChild(item);
    });
    
    document.getElementById('imageGallery').value = JSON.stringify(currentImages);
}

function moveImage(index, direction) {
    if (direction === 'up' && index > 0) {
        [currentImages[index - 1], currentImages[index]] = [currentImages[index], currentImages[index - 1]];
    } else if (direction === 'down' && index < currentImages.length - 1) {
        [currentImages[index], currentImages[index + 1]] = [currentImages[index + 1], currentImages[index]];
    }
    updateImageGallery();
}

function removeImage(index) {
    currentImages.splice(index, 1);
    updateImageGallery();
}

function editItem(item) {
    document.getElementById('modalTitle').innerText = 'Edit Menu Item';
    document.getElementById('itemId').value = item.id;
    document.getElementById('foodName').value = item.food_name;
    document.getElementById('price').value = item.price;
    document.getElementById('category').value = item.category || '';
    document.getElementById('description').value = item.description || '';
    document.getElementById('quantity').value = item.quantity || 0;
    document.getElementById('minStockLevel').value = item.min_stock_level || 5;
    
    // Load existing images
    if (item.image_gallery) {
        currentImages = JSON.parse(item.image_gallery);
    } else {
        currentImages = [];
    }
    updateImageGallery();
    
    // Change submit button
    const submitBtn = document.getElementById('submitBtn');
    submitBtn.name = 'update';
    submitBtn.innerHTML = '<i class="fas fa-save me-2"></i>Update Item';
    
    // Show modal
    const modal = new bootstrap.Modal(document.getElementById('addItemModal'));
    modal.show();
}

// Reset form when modal is closed
document.getElementById('addItemModal').addEventListener('hidden.bs.modal', function () {
    document.getElementById('menuForm').reset();
    document.getElementById('modalTitle').innerText = 'Add New Menu Item';
    document.getElementById('itemId').value = '';
    document.getElementById('submitBtn').name = 'add';
    document.getElementById('submitBtn').innerHTML = '<i class="fas fa-save me-2"></i>Save Item';
    currentImages = [];
    updateImageGallery();
});

// Handle form submission
document.getElementById('menuForm').addEventListener('submit', function(e) {
    const images = document.getElementById('imageGallery').value;
    if (images === '[]' || images === '') {
        if (!confirm('No images uploaded. Continue without images?')) {
            e.preventDefault();
            return false;
        }
    }
});
</script>

<?php include 'footer.php'; ?>