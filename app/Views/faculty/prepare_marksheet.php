<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="glass-card">
    <h2 style="font-weight: 700; margin-bottom: 0.5rem;">Upload Marksheet</h2>
    <p style="color: #6B7280; margin-bottom: 2rem;">Upload and crop the official marksheet for the selected student.</p>
    
    <div style="background: rgba(255,255,255,0.3); padding: 2rem; border-radius: 1.25rem; border: 1px solid var(--border); margin-bottom: 2.5rem; max-width: 600px;">
        <div class="form-group" style="margin-bottom: 0;">
            <label class="form-label" for="student_id" style="font-weight: 700; display: flex; align-items: center; gap: 0.5rem; margin-bottom: 1rem;">
                <span style="display:inline-block; width:8px; height:8px; background:var(--brand); border-radius:50%;"></span>
                Select Recipient Student
            </label>
            <select id="student_id" class="form-control" required style="padding: 12px; font-size: 1rem; border-radius: 12px; background: white;">
                <option value="">Choose student</option>
                <?php foreach($students as $student): ?>
                    <option value="<?= $student['id'] ?>" <?= $selected_student == $student['id'] ? 'selected' : '' ?>><?= $student['name'] ?> (<?= $student['email'] ?>)</option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <div class="form-group" style="margin-bottom: 2rem;">
        <label class="form-label" style="font-weight: 600;">Upload Marksheet Image</label>
        <input type="file" id="imageInput" accept="image/*" class="form-control" style="background: white; max-width: 500px; padding: 10px;">
    </div>

    <!-- Preview Container -->
    <div id="previewWrapper" class="glass-card" style="display: none; margin-bottom: 1.5rem; padding: 1.5rem; background: rgba(0,0,0,0.03);">
        <h4 style="margin-bottom: 1rem; font-weight: 600;">Cropped Preview</h4>
        <div id="previewImgContainer" style="max-width: 300px; border-radius: 12px; overflow: hidden; border: 1px solid var(--border); margin-bottom: 1.5rem; background: white;">
            <img id="finalPreview" style="width: 100%; height: auto; display: block;">
        </div>
        <div style="display: flex; gap: 1rem;">
            <button type="button" class="btn btn-primary" id="btnUpload" style="font-weight: 600; padding: 1rem 2rem;">Upload Marksheet</button>
            <button type="button" class="btn btn-outline" id="btnRecrop" style="padding: 1rem 2rem;">Re-crop Image</button>
        </div>
    </div>

    <!-- Cropper Modal -->
    <div id="cropperModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.85); z-index: 1000; align-items: center; justify-content: center; padding: 2rem;">
        <div style="background: white; padding: 1.5rem; border-radius: 1rem; width: 100%; max-width: 800px; max-height: 95vh; display: flex; flex-direction: column;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                <h4 style="font-weight: 600; margin: 0;">Adjust Marksheet Alignment</h4>
                <button type="button" onclick="closeModal()" style="background: none; border: none; font-size: 1.5rem; cursor: pointer;">&times;</button>
            </div>
            
            <div class="cropper-container" style="background: #e2e8f0; flex-grow: 1; min-height: 400px; height: 60vh; display: flex; align-items: center; justify-content: center; overflow: hidden; margin-bottom: 1rem;">
                <img id="image" style="max-width: 100%; max-height: 100%; display: block;">
            </div>

            <div style="display: flex; gap: 0.5rem; justify-content: space-between;">
                <div>
                    <button type="button" class="btn btn-outline" id="btnRotateLeft">&lt; Rotate</button>
                    <button type="button" class="btn btn-outline" id="btnRotateRight">Rotate &gt;</button>
                </div>
                <div>
                    <button type="button" class="btn btn-primary" id="btnSaveCrop">Confirm Alignment</button>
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
    const previewWrapper = document.getElementById('previewWrapper');
    const finalPreview = document.getElementById('finalPreview');
    const cropperModal = document.getElementById('cropperModal');
    const imageElement = document.getElementById('image');
    const btnUpload = document.getElementById('btnUpload');
    
    let originalData = null;
    let croppedData = null;

    imageInput.addEventListener('change', function(e) {
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = function(event) {
                originalData = event.target.result;
                openCropper();
            };
            reader.readAsDataURL(this.files[0]);
        }
    });

    function openCropper() {
        imageElement.src = originalData;
        cropperModal.style.display = 'flex';
        
        if (cropper) cropper.destroy();
        
        cropper = new Cropper(imageElement, {
            aspectRatio: NaN, // Free size crop
            viewMode: 1,
            autoCropArea: 0.95,
            responsive: true,
            background: false
        });
    }

    function closeModal() {
        cropperModal.style.display = 'none';
        if (cropper) cropper.destroy();
    }

    document.getElementById('btnRecrop').addEventListener('click', openCropper);

    document.getElementById('btnSaveCrop').addEventListener('click', () => {
        if (!cropper) return;
        
        const canvas = cropper.getCroppedCanvas({
            imageSmoothingQuality: 'high',
            fillColor: '#fff',
        });
        
        croppedData = canvas.toDataURL('image/jpeg', 0.85);
        finalPreview.src = croppedData;
        
        previewWrapper.style.display = 'block';
        closeModal();
    });

    document.getElementById('btnRotateLeft').addEventListener('click', () => { if(cropper) cropper.rotate(-90); });
    document.getElementById('btnRotateRight').addEventListener('click', () => { if(cropper) cropper.rotate(90); });

    btnUpload.addEventListener('click', function() {
        const studentId = document.getElementById('student_id').value;

        if (!studentId) {
            Swal.fire({ icon: 'info', title: 'Selection Missing', text: 'Please select a student.', confirmButtonColor: 'var(--brand)' });
            return;
        }

        const btnText = this.innerText;
        this.innerText = 'Sending...';
        this.disabled = true;

        fetch('<?= base_url('faculty/uploadMarksheet') ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ student_id: studentId, image: croppedData })
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                Swal.fire({ icon: 'success', title: 'Sent!', text: data.message, confirmButtonColor: 'var(--brand)' }).then(() => {
                    window.location.href = '<?= base_url('faculty') ?>';
                });
            } else {
                Swal.fire({ icon: 'error', title: 'Failed', text: data.message });
                this.innerText = btnText;
                this.disabled = false;
            }
        })
        .catch(err => {
            Swal.fire({ icon: 'error', title: 'Error', text: 'Network error.' });
            this.innerText = btnText;
            this.disabled = false;
        });
    });
</script>
<?= $this->endSection() ?>
