<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div style="max-width: 800px; margin: 0 auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h2 style="font-weight: 700; margin-bottom: 0.5rem;">Student Report Card</h2>
            <p style="color: #6B7280; font-size: 1rem;">
                Tracking grades across all evaluated subjects.
            </p>
        </div>
        <div style="display: flex; gap: 0.75rem;">
            <button id="downloadBtn" class="btn" style="background: var(--accent); color: white; padding: 0.8rem 1.75rem; border-radius: 12px; font-weight: 700; border: none; cursor: pointer; box-shadow: 0 4px 15px rgba(0, 183, 181, 0.25);">
                Download Report Image
            </button>
            <a href="<?= base_url('faculty') ?>" class="btn btn-outline" style="padding: 0.8rem 1.75rem; border-radius: 12px; font-weight: 600;">
                Back
            </a>
        </div>
    </div>

    <!-- The actual report card that gets downloaded as an image -->
    <div id="reportCardContent" style="background: white; padding: 3rem; border-radius: 1rem; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1); border: 1px solid var(--glass-border);">
        <div style="text-align: center; margin-bottom: 3rem;">
            <h1 style="font-size: 2.5rem; font-weight: 800; color: var(--primary); margin-bottom: 0.5rem;">Official Grade Report</h1>
            <h3 style="font-size: 1.25rem; font-weight: 500; color: #4B5563; margin: 0;">Student: <?= htmlspecialchars($student_name) ?></h3>
            <p style="color: #9CA3AF; font-size: 0.875rem; margin-top: 0.5rem;">Date Generated: <?= date('F j, Y') ?></p>
        </div>

        <table style="width: 100%; border-collapse: collapse; margin-bottom: 2rem;">
            <thead>
                <tr style="background: var(--primary); color: white;">
                    <th style="padding: 1rem; text-align: left; font-weight: 600; border-top-left-radius: 0.5rem;">Subject Name</th>
                    <th style="padding: 1rem; text-align: center; font-weight: 600;">Submitted Pages</th>
                    <th style="padding: 1rem; text-align: right; font-weight: 600; border-top-right-radius: 0.5rem;">Final Marks</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $totalMarks = 0;
                $evaluatedSubjects = 0;
                if (!empty($results)): 
                    foreach ($results as $index => $row): 
                        if ($row['marks'] !== null) {
                            $totalMarks += $row['marks'];
                            $evaluatedSubjects++;
                        }
                        $bg = ($index % 2 === 0) ? 'rgba(0,0,0,0.02)' : 'transparent';
                ?>
                    <tr style="background: <?= $bg ?>; border-bottom: 1px solid rgba(0,0,0,0.05);">
                        <td style="padding: 1rem; font-weight: 500; color: #1F2937;"><?= htmlspecialchars($row['subject_name']) ?></td>
                        <td style="padding: 1rem; text-align: center; color: #6B7280;"><?= $row['pages'] ?></td>
                        <td style="padding: 1rem; text-align: right; font-weight: 700; color: <?= $row['marks'] !== null ? 'var(--primary)' : '#EF4444' ?>;">
                            <?= $row['marks'] !== null ? $row['marks'] . ' / 100' : 'Pending Evaluation' ?>
                        </td>
                    </tr>
                <?php 
                    endforeach;
                else: 
                ?>
                    <tr>
                        <td colspan="3" style="padding: 2rem; text-align: center; color: #6B7280;">No data available.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <?php if ($evaluatedSubjects > 0): ?>
            <div style="display: flex; justify-content: flex-end; align-items: center; padding-top: 1rem; border-top: 2px dashed #E5E7EB;">
                <div style="text-align: right;">
                    <span style="display: block; font-size: 1rem; color: #6B7280; font-weight: 500;">Overall Average Score</span>
                    <?php 
                        $average = round($totalMarks / $evaluatedSubjects, 2); 
                        $grade = 'F';
                        if ($average >= 90) $grade = 'A+';
                        elseif ($average >= 80) $grade = 'A';
                        elseif ($average >= 70) $grade = 'B';
                        elseif ($average >= 60) $grade = 'C';
                        elseif ($average >= 50) $grade = 'D';
                    ?>
                    <span style="font-size: 2.5rem; font-weight: 800; color: var(--secondary); line-height: 1;"><?= $average ?> <span style="font-size: 1.5rem; color: #1F2937;">(<?= $grade ?>)</span></span>
                </div>
            </div>
        <?php else: ?>
            <div style="text-align: center; padding-top: 1rem; color: #9CA3AF;">
                <em>No fully evaluated subjects to calculate an average.</em>
            </div>
        <?php endif; ?>
        
        <div style="margin-top: 3rem; text-align: center; border-top: 1px solid #E5E7EB; padding-top: 1.5rem;">
            <p style="color: #9CA3AF; font-size: 0.75rem; margin: 0;">This is an officially generated digital report card from the Faculty Review Dashboard.</p>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<!-- Include html2canvas via cdn -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script>
    document.getElementById('downloadBtn').addEventListener('click', function() {
        const btn = this;
        const orgText = btn.innerText;
        btn.innerText = 'Extracting Image...';
        btn.disabled = true;

        const el = document.getElementById('reportCardContent');
        
        html2canvas(el, {scale: 3, backgroundColor: '#ffffff'}).then(canvas => {
            const link = document.createElement('a');
            link.download = 'ReportCard_<?= rawurlencode($student_name) ?>_<?= date('Y-m-d') ?>.png';
            link.href = canvas.toDataURL('image/png');
            link.click();
            
            btn.innerText = orgText;
            btn.disabled = false;
        }).catch(err => {
            console.error('Error generating image', err);
            Swal.fire({
                icon: 'error',
                title: 'Generation Failed',
                text: 'Failed to generate report image. Please try again.',
                confirmButtonColor: 'var(--danger)'
            });
            btn.innerText = orgText;
            btn.disabled = false;
        });
    });
</script>
<?= $this->endSection() ?>
