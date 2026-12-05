<?php
// Note: This file relies on the session and $user_id being set in profile.php
// We only include the form structure here.
?>
<div id="createEventSection" class="event-section" style="display:none; text-align: left;">
    <h3 style="background-color: #f65978; color: #fff;">Create a New Campus Event</h3>
    
    <form action="handle_event_creation.php" method="POST" enctype="multipart/form-data">
        
        <fieldset>
            <legend>Event Details</legend>
            
            <p>Event Name (Required)</p>
            <input type="text" name="event_name" required>

            <p>Organizer (Required)</p>
            <input type="text" name="organizer" value="<?php echo htmlspecialchars($user['name'] ?? ''); ?>" required>
            
            <p>Description (Required)</p>
            <textarea name="description" rows="5" required></textarea>

            <p>Event Type (Required)</p>
            <select name="type" required>
                <option value="">-- Select Type --</option>
                <option value="Workshop">Workshop</option>
                <option value="Seminar">Seminar</option>
                <option value="Competition">Competition</option>
                <option value="Festival">Festival</option>
                <option value="Sport">Sport</option>
                <option value="Course">Course</option>
            </select>
            
            <p>Venue (Required)</p>
            <input type="text" name="venue" required>

            <p>Mode (Required)</p>
            <select name="mode" required>
                <option value="">-- Select Mode --</option>
                <option value="Physical">Physical</option>
                <option value="Online">Online</option>
                <option value="Hybrid">Hybrid</option>
            </select>
        </fieldset>

        <fieldset>
            <legend>Schedule & Limits</legend>

            <p>Date (Required)</p>
            <input type="date" name="date" required>
            
            <p>Time (Required)</p>
            <input type="time" name="time" required>

            <p>Registration Close Date (Required)</p>
            <input type="date" name="reg_close_date" required>

            <p>Maximum Participants (Optional)</p>
            <input type="number" name="max_participants" min="1" placeholder="Leave blank for unlimited">
        </fieldset>

        <fieldset>
            <legend>Contact & Fee</legend>
            <p>Contact Person (Optional)</p>
            <input type="text" name="contact_person">
            
            <p>Contact Number (Optional)</p>
            <input type="text" name="contact_no">

            <p>Fee (Required)</p>
            <select name="fee_type" required>
                <option value="Free">Free</option>
                <option value="Amount">Amount in RM</option>
            </select>
            <input type="number" name="fee_amount" id="feeAmountInput" placeholder="Enter amount if not Free" style="display:none;" step="0.01">
            
            <script>
                // Simple JavaScript to show fee input if 'Amount' is selected
                document.querySelector('select[name="fee_type"]').addEventListener('change', function() {
                    const amountInput = document.getElementById('feeAmountInput');
                    if (this.value === 'Amount') {
                        amountInput.style.display = 'block';
                        amountInput.setAttribute('required', 'required');
                    } else {
                        amountInput.style.display = 'none';
                        amountInput.removeAttribute('required');
                    }
                });
            </script>
        </fieldset>
        
        <fieldset>
            <legend>Event Poster (Required)</legend>
            <p>Upload Event Poster (Max 4 posters allowed)</p>
            <input type="file" name="event_poster[]" accept="image/*" multiple required>
        </fieldset>
        
        <fieldset>
            <legend>Remarks/Notes (Optional)</legend>
            <textarea name="remarks" rows="3"></textarea>
        </fieldset>

        <button type="submit" class="save-btn" style="background-color: #f65978; color: white;">Submit New Event</button>
        <button type="button" class="edit-btn" onclick="toggleCreateEvent()">Cancel</button>
    </form>
</div>