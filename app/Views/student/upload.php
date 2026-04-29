<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="glass-card">
    <h2 style="font-weight: 700; margin-bottom: 0.5rem;">Answer sheet preparation</h2>
    <p style="color: #6B7280; margin-bottom: 2rem;">Everything is grouped into a single dashboard card so the upload path stays clean and aligned.</p>
    
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2.5rem; background: rgba(255,255,255,0.6); padding: 1.5rem; border-radius: 1.25rem; border: 1px solid var(--border); box-shadow: 0 8px 30px rgba(0,0,0,0.06);">
        <div class="form-group" style="margin-bottom: 0;">
            <label class="form-label" for="subject_id" style="font-weight: 700; display: flex; align-items: center; gap: 0.5rem;">
                <span style="display:inline-block; width:8px; height:8px; background:var(--brand); border-radius:50%;"></span>
                Select Subject
            </label>
            <select id="subject_id" class="form-control" required style="padding: 12px; font-size: 1rem; border-radius: 12px; background: white;">
                <option value="">Choose subject</option>
                <?php foreach($subjects as $subject): ?>
                    <option value="<?= $subject['id'] ?>"><?= $subject['name'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group" style="margin-bottom: 0;">
            <label class="form-label" style="font-weight: 700; display: flex; align-items: center; gap: 0.5rem;">
                <span style="display:inline-block; width:8px; height:8px; background:var(--accent); border-radius:50%;"></span>
                Upload Images (Bulk)
            </label>
            <div style="position: relative;">
                <input type="file" id="imageInput" accept="image/*" multiple class="form-control" style="background: white; padding: 10px; border-radius: 12px;">
                <small style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); color: var(--muted); pointer-events: none; font-size: 0.75rem;">Multi-select enabled</small>
            </div>
        </div>
    </div>

    <!-- Marksheet Center -->
    <?php if (!empty($marksheets)): ?>
        <div class="glass-card" style="margin-top: 3rem; background: rgba(255,255,255,0.4);">
            <h3 style="margin-bottom: 1.5rem; font-weight: 700; display: flex; align-items: center; gap: 0.75rem;">
                <span style="font-size: 1.5rem;">📜</span> Available Marksheets
            </h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 1rem;">
                <?php foreach($marksheets as $ms): ?>
                    <div style="background: white; padding: 1.5rem; border-radius: 16px; border: 1px solid var(--border); box-shadow: 0 10px 25px rgba(0,0,0,0.05); transition: transform 0.2s;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                        <strong style="display: block; margin-bottom: 0.5rem; font-size: 1.05rem;">
                            <?= !empty($ms['subject_name']) ? htmlspecialchars($ms['subject_name']) : 'General Marksheet' ?>
                        </strong>
                        <span style="color: var(--muted); font-size: 0.85rem; display: block; margin-bottom: 1.25rem;">Uploaded: <?= date('M d, Y', strtotime($ms['created_at'])) ?></span>
                        <a href="<?= base_url($ms['file_path']) ?>" target="_blank" class="btn btn-outline btn-block" style="font-size: 0.9rem;">View / Download</a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Thumbnails Container -->
    <div id="thumbnailsWrapper" class="glass-card" style="display: none; margin-bottom: 1.5rem; padding: 1.5rem; background: rgba(0,0,0,0.03);">
        <h4 style="margin-bottom: 1rem; font-weight: 600;">Uploaded Pages (Click preview to crop/edit)</h4>
        <div id="thumbnailsList" style="display: flex; gap: 1rem; flex-wrap: wrap; margin-bottom: 1.5rem;"></div>
        <button type="button" class="btn btn-primary" id="btnUpload" style="font-weight: 600; font-size: 1.1rem; padding: 1rem 2rem;">Submit Answer Sheets</button>
    </div>

    <!-- Cropper Modal -->
    <div id="cropperModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.85); z-index: 1000; align-items: center; justify-content: center; padding: 2rem;">
        <div style="background: white; padding: 1.5rem; border-radius: 1rem; width: 100%; max-width: 800px; max-height: 95vh; display: flex; flex-direction: column;">
            <h4 style="margin-bottom: 1rem; font-weight: 600;">Crop Page (A4 Format)</h4>
            
            <div class="cropper-container" style="background: #e2e8f0; flex-grow: 1; min-height: 400px; height: 60vh; display: flex; align-items: center; justify-content: center; overflow: hidden; margin-bottom: 1rem;">
                <img id="image" style="max-width: 100%; max-height: 100%; display: block;">
            </div>

            <div style="display: flex; gap: 0.5rem; justify-content: space-between;">
                <div>
                    <button type="button" class="btn btn-outline" id="btnRotateLeft">&lt; Rotate</button>
                    <button type="button" class="btn btn-outline" id="btnRotateRight">Rotate &gt;</button>
                </div>
                <div>
                    <button type="button" class="btn btn-outline" id="btnCancelCrop" style="border-color: #9CA3AF; color: #4B5563;">Cancel</button>
                    <button type="button" class="btn btn-primary" id="btnSaveCrop">Save Crop</button>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    let cropper;
    const imageInput = document.getElementById('imageInput');
    const thumbnailsWrapper = document.getElementById('thumbnailsWrapper');
    const thumbnailsList = document.getElementById('thumbnailsList');
    const cropperModal = document.getElementById('cropperModal');
    const imageElement = document.getElementById('image');
    const btnUpload = document.getElementById('btnUpload');
    
    // Store original and cropped base64 images
    // Array format: { id: index, original: 'data:image...', cropped: 'data:image...' }
    let pages = [];
    let currentIndex = -1;

    imageInput.addEventListener('change', function(e) {
        const files = e.target.files;
        if (files.length > 0) {
            thumbnailsWrapper.style.display = 'block';
            for (let i = 0; i < files.length; i++) {
                const file = files[i];
                const reader = new FileReader();
                reader.onload = function(event) {
                    const base64 = event.target.result;
                    const id = Date.now() + i;
                    
                    pages.push({
                        id: id,
                        original: base64,
                        cropped: base64 // Initially uncropped
                    });
                    renderThumbnails();
                };
                reader.readAsDataURL(file);
            }
        }
    });

    function renderThumbnails() {
        thumbnailsList.innerHTML = '';
        pages.forEach((page, index) => {
            const thumbDiv = document.createElement('div');
            thumbDiv.style.width = '140px';
            thumbDiv.style.display = 'flex';
            thumbDiv.style.flexDirection = 'column';
            thumbDiv.style.border = '1px solid rgba(0,0,0,0.1)';
            thumbDiv.style.borderRadius = '12px';
            thumbDiv.style.overflow = 'hidden';
            thumbDiv.style.position = 'relative';
            thumbDiv.style.boxShadow = '0 5px 15px rgba(0,0,0,0.05)';
            thumbDiv.style.background = 'white';

            const imgContainer = document.createElement('div');
            imgContainer.style.height = '160px';
            imgContainer.style.width = '100%';
            imgContainer.style.cursor = 'pointer';
            imgContainer.onclick = () => openCropper(index);

            const img = document.createElement('img');
            img.src = page.cropped;
            img.style.width = '100%';
            img.style.height = '100%';
            img.style.objectFit = 'cover';
            imgContainer.appendChild(img);

            const badge = document.createElement('div');
            badge.innerText = `P${index + 1}`;
            badge.style.position = 'absolute';
            badge.style.top = '0';
            badge.style.left = '0';
            badge.style.background = 'var(--brand)';
            badge.style.color = 'white';
            badge.style.padding = '3px 10px';
            badge.style.fontSize = '0.75rem';
            badge.style.fontWeight = 'bold';
            badge.style.borderBottomRightRadius = '8px';

            const controlsDiv = document.createElement('div');
            controlsDiv.style.display = 'flex';
            controlsDiv.style.height = '35px';
            controlsDiv.style.borderTop = '1px solid #e2e8f0';

            const btnEdit = document.createElement('button');
            btnEdit.innerText = 'Edit';
            btnEdit.style.flex = '1';
            btnEdit.style.border = 'none';
            btnEdit.style.background = '#f8fafc';
            btnEdit.style.color = 'var(--brand)';
            btnEdit.style.fontWeight = '600';
            btnEdit.style.fontSize = '0.8rem';
            btnEdit.style.cursor = 'pointer';
            btnEdit.style.transition = '0.2s';
            btnEdit.onmouseover = () => btnEdit.style.background = '#e0f2fe';
            btnEdit.onmouseout = () => btnEdit.style.background = '#f8fafc';
            btnEdit.onclick = () => openCropper(index);

            const btnRemove = document.createElement('button');
            btnRemove.innerText = 'Delete';
            btnRemove.style.flex = '1';
            btnRemove.style.border = 'none';
            btnRemove.style.borderLeft = '1px solid #e2e8f0';
            btnRemove.style.background = '#fef2f2';
            btnRemove.style.color = '#ef4444';
            btnRemove.style.fontWeight = '600';
            btnRemove.style.fontSize = '0.8rem';
            btnRemove.style.cursor = 'pointer';
            btnRemove.style.transition = '0.2s';
            btnRemove.onmouseover = () => btnRemove.style.background = '#fee2e2';
            btnRemove.onmouseout = () => btnRemove.style.background = '#fef2f2';
            btnRemove.onclick = () => removePage(index);

            controlsDiv.appendChild(btnEdit);
            controlsDiv.appendChild(btnRemove);

            thumbDiv.appendChild(imgContainer);
            thumbDiv.appendChild(badge);
            thumbDiv.appendChild(controlsDiv);
            thumbnailsList.appendChild(thumbDiv);
        });

        if (pages.length === 0) {
            thumbnailsWrapper.style.display = 'none';
            if(imageInput) imageInput.value = '';
        }
    }

    function removePage(index) {
        Swal.fire({
            title: 'Delete Page?',
            text: "Are you sure you want to remove this answer sheet page?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                pages.splice(index, 1);
                renderThumbnails();
                Toast.fire({
                    icon: 'success',
                    title: 'Page removed'
                });
            }
        });
    }

    function openCropper(index) {
        currentIndex = index;
        const page = pages[index];
        imageElement.src = page.original;
        
        cropperModal.style.display = 'flex';
        
        if (cropper) cropper.destroy();
        
        cropper = new Cropper(imageElement, {
            aspectRatio: 210 / 297, // Strict A4 Aspect Ratio
            viewMode: 1,
            autoCropArea: 0.95,
            responsive: true,
            background: false
        });
    }

    document.getElementById('btnCancelCrop').addEventListener('click', () => {
        cropperModal.style.display = 'none';
        if (cropper) cropper.destroy();
        currentIndex = -1;
    });

    document.getElementById('btnSaveCrop').addEventListener('click', () => {
        if (!cropper || currentIndex === -1) return;
        
        // Get high res crop
        const canvas = cropper.getCroppedCanvas({
            width: 1200,
            height: 1697,
            imageSmoothingEnabled: true,
            imageSmoothingQuality: 'high',
            fillColor: '#fff',
        });
        
        const croppedBase64 = canvas.toDataURL('image/jpeg', 0.85);
        pages[currentIndex].cropped = croppedBase64;
        
        renderThumbnails();
        
        cropperModal.style.display = 'none';
        cropper.destroy();
        currentIndex = -1;
    });

    document.getElementById('btnRotateLeft').addEventListener('click', () => { if(cropper) cropper.rotate(-90); });
    document.getElementById('btnRotateRight').addEventListener('click', () => { if(cropper) cropper.rotate(90); });

    btnUpload.addEventListener('click', function() {
        const subjectId = document.getElementById('subject_id').value;

        if (!subjectId) {
            Swal.fire({
                icon: 'info',
                title: 'Subject Missing',
                text: 'Please select a subject first.',
                confirmButtonColor: 'var(--brand)'
            });
            return;
        }

        if (pages.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'No Images',
                text: 'Please upload at least one image.',
                confirmButtonColor: 'var(--brand)'
            });
            return;
        }

        const btnOriginalText = btnUpload.innerText;
        btnUpload.innerText = 'Processing...';
        btnUpload.disabled = true;

        const payload = {
            subject_id: subjectId,
            images: pages.map(p => p.cropped)
        };

        fetch('<?= base_url('student/upload') ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(payload)
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: 'Upload Successful',
                    text: data.message,
                    confirmButtonColor: 'var(--brand)'
                }).then(() => {
                    window.location.reload();
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Upload Failed',
                    text: data.message || 'Something went wrong during the upload.',
                    confirmButtonColor: '#ef4444'
                });
                btnUpload.innerText = btnOriginalText;
                btnUpload.disabled = false;
            }
        })
        .catch(err => {
            console.error(err);
            Swal.fire({
                icon: 'error',
                title: 'Network Error',
                text: 'Could not connect to the server. Please check your connection.',
                confirmButtonColor: '#ef4444'
            });
            btnUpload.innerText = btnOriginalText;
            btnUpload.disabled = false;
        });
    });
</script>
<?= $this->endSection() ?>
