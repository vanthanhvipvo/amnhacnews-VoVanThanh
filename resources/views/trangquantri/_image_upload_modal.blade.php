<div id="imageUploadModal" class="modal"
    style="display:none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.6);">
    <div class="modal-content"
        style="background: linear-gradient(145deg, #ffffff, #f0f0f0); margin: 10% auto; padding: 25px 30px; border-radius: 16px; width: 400px; position: relative; box-shadow: 0 8px 20px rgba(0,0,0,0.3); transition: all 0.3s ease;">

        <span class="modal-close" onclick="closeImageUploadModal()"
            style="color: #333; position: absolute; top: 10px; right: 15px; font-size: 28px; font-weight: bold; cursor: pointer;">
            &times;
        </span>

        <h3 style="text-align: center; margin-bottom: 20px; color: #007bff;">🖼️ Cập nhật ảnh đại diện</h3>

        <form method="POST" action="{{ route('account.update', Auth::user()->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- Danh sách ảnh có sẵn --}}
            <div style="margin-bottom: 15px;">
                <label style="font-weight: 600; display: block; margin-bottom: 6px;">Chọn ảnh có sẵn:</label>
                <div id="imageGrid"
                    style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; max-height: 200px; overflow-y: auto; border: 1px solid #ccc; padding: 10px; border-radius: 6px; background: #fafafa;">
                    @foreach ($existingImages as $img)
                        <img src="{{ asset($img) }}"
                            onclick="selectExistingImage('{{ $img }}', this)"
                            style="width: 100%; height: 80px; object-fit: cover; border-radius: 6px; cursor: pointer; border: 3px solid transparent; transition: 0.2s;">
                    @endforeach
                </div>
                <input type="hidden" name="selected_image" id="selected_image">
            </div>

            {{-- Hoặc tải ảnh mới --}}
            <div style="margin-bottom: 15px;">
                <label for="image" style="font-weight: 600; display: block; margin-bottom: 6px;">Hoặc tải ảnh
                    mới:</label>
                <input type="file" id="image" name="image" accept="image/*"
                    style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px; background-color: #fff;">
            </div>

            {{-- Preview ảnh được chọn --}}
            <div id="preview" style="text-align:center; margin-bottom: 15px; display:none;">
                <p style="margin-bottom: 8px; color: #555;">Ảnh đã chọn:</p>
                <img id="previewImage" src="" alt="Preview"
                    style="max-width: 100%; height: auto; border-radius: 8px; border: 2px solid #007bff;">
            </div>

            <button type="submit"
                style="width: 100%; padding: 10px; background-color: #007bff; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: bold;">
                💾 Lưu ảnh
            </button>
        </form>
    </div>
</div>

<script>
    function openImageUploadModal() {
        document.getElementById('imageUploadModal').style.display = 'block';
        clearSelection();
    }

    function closeImageUploadModal() {
        document.getElementById('imageUploadModal').style.display = 'none';
    }

    window.addEventListener('click', function(event) {
        const modal = document.getElementById('imageUploadModal');
        if (event.target === modal) {
            modal.style.display = 'none';
        }
    });

    function selectExistingImage(path, imgElement) {
        document.getElementById('selected_image').value = path;

        const images = imgElement.parentNode.querySelectorAll('img');
        images.forEach(img => img.style.border = '3px solid transparent');
        imgElement.style.border = '3px solid #007bff';

        document.getElementById('previewImage').src = path;
        document.getElementById('preview').style.display = 'block';

        // Clear uploaded file if previously selected
        document.getElementById('image').value = '';
    }

    document.getElementById('image').addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            document.getElementById('selected_image').value = '';
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('previewImage').src = e.target.result;
                document.getElementById('preview').style.display = 'block';

                // Remove border on all existing image options
                const allImages = document.querySelectorAll('#imageGrid img');
                allImages.forEach(img => img.style.border = '3px solid transparent');
            };
            reader.readAsDataURL(file);
        }
    });

    function clearSelection() {
        document.getElementById('preview').style.display = 'none';
        document.getElementById('selected_image').value = '';
        document.getElementById('image').value = '';
        const allImages = document.querySelectorAll('#imageGrid img');
        allImages.forEach(img => img.style.border = '3px solid transparent');
    }
</script>
</create_file>
