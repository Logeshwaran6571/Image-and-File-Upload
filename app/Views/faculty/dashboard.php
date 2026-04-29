<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<?php
    $totalSheets = count($submissions ?? []);
    // Unique list of students for the Report Center
    $studentsList = [];
    foreach($submissions as $s) {
        if (!isset($studentsList[$s['user_id']])) {
            $studentsList[$s['user_id']] = [
                'id' => $s['user_id'],
                'name' => $s['student_name']
            ];
        }
    }
    $uniqueStudentsCount = count($studentsList);
    $uniqueSubjectsCount = count(array_unique(array_column($submissions ?? [], 'subject_name')));
?>

<div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; margin-bottom: 2rem;">
    <div class="glass-card" style="padding: 1.5rem; text-align: center;">
        <span style="display: block; font-size: 2.5rem; font-weight: 700; color: var(--brand);"><?= $totalSheets ?></span>
        <span style="color: #6B7280; font-weight: 500;">Digitized Sheets</span>
    </div>
    <div class="glass-card" style="padding: 1.5rem; text-align: center;">
        <span style="display: block; font-size: 2.5rem; font-weight: 700; color: var(--brand);"><?= $uniqueStudentsCount ?></span>
        <span style="color: #6B7280; font-weight: 500;">Students Represented</span>
    </div>
    <div class="glass-card" style="padding: 1.5rem; text-align: center;">
        <span style="display: block; font-size: 2.5rem; font-weight: 700; color: var(--brand);"><?= $uniqueSubjectsCount ?></span>
        <span style="color: #6B7280; font-weight: 500;">Subjects in Review</span>
    </div>
</div>

<div class="glass-card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h2 style="font-weight: 700; margin: 0;">Recent Submissions</h2>
        <div style="display: flex; gap: 0.5rem;">
            <a href="<?= base_url('faculty/prepareMarksheet') ?>" class="btn" style="background: var(--brand); color: white; padding: 0.5rem 1rem; font-size: 0.9rem; border-radius: 8px;">+ Upload Marksheet</a>
            <span style="background: rgba(16, 185, 129, 0.1); color: var(--secondary); padding: 0.5rem 1rem; border-radius: 9999px; font-weight: 600; font-size: 0.875rem;">Newest first</span>
        </div>
    </div>
    
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: separate; border-spacing: 0 10px; text-align: left;">
            <thead>
                <tr>
                    <th style="padding: 1rem; font-weight: 600; color: #64748b;">Student</th>
                    <th style="padding: 1rem; font-weight: 600; color: #64748b;">Subject</th>
                    <th style="padding: 1rem; font-weight: 600; color: #64748b;">Pages</th>
                    <th style="padding: 1rem; font-weight: 600; color: #64748b;">Marks</th>
                    <th style="padding: 1rem; font-weight: 600; color: #64748b; text-align: center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($submissions)): ?>
                    <tr>
                        <td colspan="5" style="padding: 2rem; text-align: center; color: #6B7280;">No answer sheets submitted yet.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach($submissions as $submission): ?>
                        <tr style="background: white; border-radius: 12px; box-shadow: 0 2px 5px rgba(0,0,0,0.02);">
                            <td style="padding: 1.25rem 1rem; border-top-left-radius: 12px; border-bottom-left-radius: 12px; font-weight: 500;"><?= htmlspecialchars($submission['student_name']) ?></td>
                            <td style="padding: 1.25rem 1rem; color: #4B5563;"><?= htmlspecialchars($submission['subject_name']) ?></td>
                            <td style="padding: 1.25rem 1rem;">
                                <span style="background: #e0f2fe; color: #0369a1; padding: 0.25rem 0.75rem; border-radius: 12px; font-weight: 600; font-size: 0.75rem;">
                                    <?= $submission['pages'] ?> Page(s)
                                </span>
                            </td>
                            <td style="padding: 1.25rem 1rem; font-weight: 700;">
                                <?= $submission['marks'] !== null ? htmlspecialchars($submission['marks']) . '/100' : '<span style="color:#f43f5e; font-weight:500;">Pending</span>' ?>
                            </td>
                            <td style="padding: 1.25rem 1rem; text-align: center; border-top-right-radius: 12px; border-bottom-right-radius: 12px; display: flex; gap: 0.5rem; justify-content: center;">
                                <a href="<?= base_url('faculty/preview/' . htmlspecialchars($submission['submission_uuid'])) ?>" class="btn btn-outline" style="padding: 0.4rem 1rem; font-size: 0.85rem; border-radius: 8px;">Preview</a>
                                <a href="<?= base_url('faculty/prepareMarksheet?student_id=' . $submission['user_id'] . '&subject_id=' . $submission['subject_id']) ?>" class="btn" style="padding: 0.4rem 1rem; font-size: 0.85rem; background: var(--secondary); color: white; border-radius: 8px;">Upload Marksheet</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Student Report Center (Consolidated) -->
<div class="glass-card" style="margin-top: 2rem;">
    <h3 style="font-weight: 700; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.75rem;">
        <span style="font-size: 1.5rem;">📊</span> Student Report Center
    </h3>
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem;">
        <?php foreach($studentsList as $student): ?>
            <div style="background: white; padding: 1.25rem; border-radius: 16px; border: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; box-shadow: 0 4px 15px rgba(0,0,0,0.03);">
                <div>
                    <strong style="display: block; font-size: 1.1rem; color: #1e293b;"><?= htmlspecialchars($student['name']) ?></strong>
                    <span style="font-size: 0.8rem; color: #64748b;">Summary Evaluation</span>
                </div>
                <a href="<?= base_url('faculty/reportCard/' . htmlspecialchars($student['id'])) ?>" class="btn" style="background: var(--brand); color: white; padding: 0.6rem 1.25rem; font-size: 0.85rem; border-radius: 10px; font-weight: 600;">Report Card</a>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?= $this->endSection() ?>
