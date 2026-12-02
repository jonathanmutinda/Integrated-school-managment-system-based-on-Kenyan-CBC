
<div id="teacher-delete-modal" class="teacher-delete-modal" hidden>
    <div class="teacher-delete-dialog" role="dialog"
         aria-modal="true" aria-labelledby="teacher-delete-title">

        <h3 id="teacher-delete-title">Delete Teacher?</h3>

        <p id="teacher-delete-message">
            Are you sure you want to delete this teacher? This action cannot be undone.
        </p>

        <form id="teacher-delete-form" method="POST">
            @csrf
            @method('DELETE')

            <div class="teacher-delete-buttons">
                <button type="button" class="teacher-delete-cancel"
                        onclick="closeTeacherDeleteModal()">
                    Cancel
                </button>

                <button type="submit" class="teacher-delete-confirm">
                    Delete Teacher
                </button>
            </div>
        </form>
    </div>
</div>
