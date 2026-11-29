<?php
// dhairya(20241BCA0069)
?>
    </main>

    <div id="deleteModal" class="modal-overlay">
        <div class="modal-box">
            <h3 class="modal-title">&#9888; Confirm Deletion</h3>
            <p class="modal-text">
                Are you sure you want to delete <strong id="deleteStudentName">this student</strong>? 
                This action will remove the record from both the MySQL database and the synchronized XML file.
            </p>
            <div class="modal-actions">
                <button type="button" id="modalCancelBtn" class="btn btn-secondary">Cancel</button>
                <a href="#" id="deleteConfirmBtn" class="btn btn-danger">&#128465; Confirm Delete</a>
            </div>
        </div>
    </div>

    <footer class="footer">
        <div class="footer-container">
            <div>
                <span class="footer-brand">University Student Information & Academic Management System</span>
                <div>&copy; 2026 Department of Computer Applications. All rights reserved.</div>
            </div>
            <div>
                <span class="footer-course-outcome">
                    Course Outcome: Interactive Web Applications (HTML, CSS, JS, PHP, MySQL, XML)
                </span>
            </div>
        </div>
    </footer>

    <script src="assets/js/validation.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
