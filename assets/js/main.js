/**
 * Main Interactive Application Scripts
 * University Student Information and Academic Management System
 */

document.addEventListener('DOMContentLoaded', () => {

    // ==========================================
    // 1. ALERT DISMISSAL
    // ==========================================
    const alertCloses = document.querySelectorAll('.alert-close');
    alertCloses.forEach(btn => {
        btn.addEventListener('click', () => {
            const alert = btn.closest('.alert');
            if (alert) {
                alert.style.transition = 'opacity 0.25s ease, transform 0.25s ease';
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-10px)';
                setTimeout(() => alert.remove(), 250);
            }
        });
    });

    // Auto dismiss flash success alerts after 5 seconds
    const autoAlerts = document.querySelectorAll('.alert-success');
    autoAlerts.forEach(alert => {
        setTimeout(() => {
            if (alert && alert.parentElement) {
                alert.style.transition = 'opacity 0.5s ease';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            }
        }, 5000);
    });

    // ==========================================
    // 2. LIVE SEARCH & FILTERING (STUDENTS TABLE)
    // ==========================================
    const searchInput = document.getElementById('tableSearch');
    const courseFilter = document.getElementById('courseFilter');
    const semesterFilter = document.getElementById('semesterFilter');
    const studentsTable = document.getElementById('studentsTable');

    if (studentsTable) {
        const rows = studentsTable.querySelectorAll('tbody tr');
        const emptyState = document.getElementById('emptySearchState');
        const countDisplay = document.getElementById('recordCountDisplay');

        function filterTable() {
            const query = searchInput ? searchInput.value.toLowerCase().trim() : '';
            const selectedCourse = courseFilter ? courseFilter.value.toLowerCase().trim() : '';
            const selectedSemester = semesterFilter ? semesterFilter.value.toLowerCase().trim() : '';

            let visibleCount = 0;

            rows.forEach(row => {
                // If it's the "No records" row, skip
                if (row.classList.contains('no-data-row')) return;

                const text = row.innerText.toLowerCase();
                const rowCourse = row.getAttribute('data-course')?.toLowerCase() || '';
                const rowSemester = row.getAttribute('data-semester')?.toLowerCase() || '';

                const matchesQuery = query === '' || text.includes(query);
                const matchesCourse = selectedCourse === '' || rowCourse === selectedCourse;
                const matchesSemester = selectedSemester === '' || rowSemester === selectedSemester;

                if (matchesQuery && matchesCourse && matchesSemester) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            if (countDisplay) {
                countDisplay.textContent = visibleCount;
            }

            if (emptyState) {
                if (visibleCount === 0 && rows.length > 0) {
                    emptyState.style.display = 'block';
                } else {
                    emptyState.style.display = 'none';
                }
            }
        }

        if (searchInput) searchInput.addEventListener('input', filterTable);
        if (courseFilter) courseFilter.addEventListener('change', filterTable);
        if (semesterFilter) semesterFilter.addEventListener('change', filterTable);
    }

    // ==========================================
    // 3. DELETE CONFIRMATION MODAL
    // ==========================================
    const deleteModal = document.getElementById('deleteModal');
    const deleteStudentName = document.getElementById('deleteStudentName');
    const deleteConfirmBtn = document.getElementById('deleteConfirmBtn');
    const modalCancelBtn = document.getElementById('modalCancelBtn');

    if (deleteModal) {
        // Trigger modal on delete button click
        document.querySelectorAll('.btn-trigger-delete').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                const id = btn.getAttribute('data-id');
                const name = btn.getAttribute('data-name');
                const regNo = btn.getAttribute('data-reg');

                if (deleteStudentName) {
                    deleteStudentName.textContent = `${name} (${regNo})`;
                }

                if (deleteConfirmBtn) {
                    deleteConfirmBtn.setAttribute('href', `student_delete.php?id=${encodeURIComponent(id)}`);
                }

                deleteModal.classList.add('active');
            });
        });

        // Cancel modal
        if (modalCancelBtn) {
            modalCancelBtn.addEventListener('click', () => {
                deleteModal.classList.remove('active');
            });
        }

        // Close on background click
        deleteModal.addEventListener('click', (e) => {
            if (e.target === deleteModal) {
                deleteModal.classList.remove('active');
            }
        });
    }

});
