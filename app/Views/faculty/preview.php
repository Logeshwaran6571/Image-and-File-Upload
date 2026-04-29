<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="glass-card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h2 style="font-weight: 700; margin-bottom: 0.5rem;">Submission Preview</h2>
            <p style="color: #6B7280; font-size: 0.875rem;">
                <strong>Student:</strong> <?= htmlspecialchars($metadata['student_name']) ?> &nbsp;|&nbsp;
                <strong>Subject:</strong> <?= htmlspecialchars($metadata['subject_name']) ?> &nbsp;|&nbsp;
                <strong>Date:</strong> <?= date('M d, Y h:i A', strtotime($metadata['created_at'])) ?>
            </p>
        </div>
        <div style="display: flex; align-items: center; gap: 1rem;">
            <form action="<?= base_url('faculty/saveMarks') ?>" method="POST" style="display: flex; align-items: center; gap: 0.5rem; background: rgba(255,255,255,0.7); padding: 0.5rem 1.25rem; border-radius: 12px; border: 1px solid var(--border); box-shadow: 0 4px 15px rgba(0,0,0,0.03);">
                <input type="hidden" name="submission_uuid" value="<?= htmlspecialchars($metadata['submission_uuid']) ?>">
                <label for="marks" style="font-weight: 700; font-size: 0.9rem; color: #1e293b;">Marks:</label>
                <input type="number" name="marks" id="marks" class="form-control" value="<?= esc($marks) ?>" placeholder="0-100" min="0" max="100" style="width: 70px; padding: 0.5rem; border-radius: 8px; border: 1px solid #e2e8f0;" required>
                <button type="submit" class="btn btn-primary" style="padding: 0.6rem 1.25rem; font-size: 0.9rem; border-radius: 10px; font-weight: 600;">Save Marks</button>
            </form>
            
            <a href="<?= base_url('faculty/downloadPdf/' . htmlspecialchars($metadata['submission_uuid'])) ?>" class="btn" style="background: var(--brand); color: white; padding: 0.8rem 1.5rem; font-size: 0.9rem; border-radius: 12px; font-weight: 600; box-shadow: 0 4px 12px rgba(11, 165, 233, 0.2);">
                Download PDF
            </a>
            <a href="<?= base_url('faculty') ?>" class="btn btn-outline" style="padding: 0.8rem 1.5rem; border-radius: 12px;">
                Back
            </a>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem; border-top: 1px solid rgba(0,0,0,0.1); padding-top: 2rem;">
        <?php foreach ($sheets as $index => $sheet): ?>
            <div style="background: white; padding: 1rem; border-radius: 0.5rem; border: 1px solid rgba(0,0,0,0.1); box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); transition: transform 0.2s;">
                <div style="font-weight: 600; text-align: center; margin-bottom: 1rem; color: #4B5563;">
                    Page <?= $index + 1 ?>
                </div>
                <img src="<?= base_url(htmlspecialchars($sheet['formatted_path'])) ?>" alt="Page <?= $index + 1 ?>" style="width: 100%; height: auto; border-radius: 0.25rem; border: 1px solid #E5E7EB; cursor: pointer;" onclick="openFullscreen(this.src)">
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Fullscreen Modal -->
<div id="imageModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.9); z-index: 9999; justify-content: center; align-items: center; padding: 2rem;">
    <span onclick="closeFullscreen()" style="position: absolute; top: 20px; right: 30px; color: white; font-size: 40px; font-weight: bold; cursor: pointer; line-height: 1;">&times;</span>
    <img id="fullscreenImg" style="max-width: 100%; max-height: 100%; object-fit: contain; box-shadow: 0 0 20px rgba(0,0,0,0.5);">
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    const modal = document.getElementById("imageModal");
    const modalImg = document.getElementById("fullscreenImg");

    function openFullscreen(src) {
        modal.style.display = "flex";
        modalImg.src = src;
        document.body.style.overflow = "hidden"; // Prevent scrolling
    }

    function closeFullscreen() {
        modal.style.display = "none";
        document.body.style.overflow = "auto";
    }

    // Close on background click
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            closeFullscreen();
        }
    });
    
    // Close on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === "Escape" && modal.style.display === "flex") {
            closeFullscreen();
        }
    });

    // Restrict marks input to 0-100 only
    const marksInput = document.getElementById('marks');
    if (marksInput) {
        marksInput.addEventListener('input', function() {
            let val = parseInt(this.value);
            if (val > 100) this.value = 100;
            if (val < 0) this.value = 0;
            
            // Prevent non-numeric characters if any slip through
            if (this.value.length > 3 && val <= 100) {
                this.value = this.value.slice(0, 3);
            }
        });
    }
</script>
<?= $this->endSection() ?>
