<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BCSL504 Registration &amp; Application | Akshata PM</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="page-shell">
        <header class="editorial-header">
            <p class="eyebrow">BCSL504 &bull; Web Technology Lab &bull; Assignment 2</p>
            <h1>Online Registration &amp; Application</h1>
            <p class="subtitle">
                Curated program enrollment for <strong>Akshata PM</strong>. Complete the form below to generate your official registration receipt.
            </p>
        </header>

        <section class="luxury-card" aria-labelledby="form-heading">
            <div class="card-top-bar">
                <h2 id="form-heading" class="card-title">Applicant Dossier</h2>
                <span class="badge">Session 2026</span>
            </div>

            <form id="registrationForm" action="slip.php" method="POST" novalidate>
                <div class="form-grid">
                    <!-- Full Name -->
                    <div class="form-group" data-field="full_name">
                        <label for="full_name">Full Name <span class="req">*</span></label>
                        <input
                            type="text"
                            id="full_name"
                            name="full_name"
                            placeholder="Akshata PM"
                            autocomplete="name"
                            required
                        >
                        <div class="error-msg" role="alert" aria-live="polite"></div>
                    </div>

                    <!-- Student USN -->
                    <div class="form-group" data-field="usn">
                        <label for="usn">Student USN <span class="req">*</span></label>
                        <input
                            type="text"
                            id="usn"
                            name="usn"
                            placeholder="e.g., 1BI23CS012"
                            autocomplete="off"
                            required
                        >
                        <div class="error-msg" role="alert" aria-live="polite"></div>
                    </div>

                    <!-- Email Address -->
                    <div class="form-group" data-field="email">
                        <label for="email">Email Address <span class="req">*</span></label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Akshathapm28@gmail.com"
                            autocomplete="email"
                            required
                        >
                        <div class="error-msg" role="alert" aria-live="polite"></div>
                    </div>

                    <!-- Mobile Number -->
                    <div class="form-group" data-field="mobile">
                        <label for="mobile">Mobile Number <span class="req">*</span></label>
                        <input
                            type="tel"
                            id="mobile"
                            name="mobile"
                            placeholder="8762083025"
                            maxlength="10"
                            inputmode="numeric"
                            autocomplete="tel"
                            required
                        >
                        <div class="error-msg" role="alert" aria-live="polite"></div>
                    </div>

                    <!-- Branch & Semester -->
                    <div class="form-group" data-field="branch_sem">
                        <label for="branch_sem">Branch &amp; Semester <span class="req">*</span></label>
                        <select id="branch_sem" name="branch_sem" required>
                            <option value="">-- Select Branch &amp; Semester --</option>
                            <option value="B.Tech CSE - 5th Sem">B.Tech CSE - 5th Sem</option>
                            <option value="B.Tech CSE - 3rd Sem">B.Tech CSE - 3rd Sem</option>
                            <option value="B.Tech CSE - 7th Sem">B.Tech CSE - 7th Sem</option>
                            <option value="ISE - 5th Sem">ISE - 5th Sem</option>
                            <option value="AIML - 5th Sem">AIML - 5th Sem</option>
                        </select>
                        <div class="error-msg" role="alert" aria-live="polite"></div>
                    </div>

                    <!-- Preferred Date -->
                    <div class="form-group" data-field="preferred_date">
                        <label for="preferred_date">Preferred Date <span class="req">*</span></label>
                        <input
                            type="date"
                            id="preferred_date"
                            name="preferred_date"
                            required
                        >
                        <div class="error-msg" role="alert" aria-live="polite"></div>
                    </div>

                    <!-- Program Track (Radio) -->
                    <div class="form-group full-span" data-field="program_track">
                        <span class="group-label">Program Track <span class="req">*</span></span>
                        <div class="choice-grid">
                            <label class="choice-pill">
                                <input type="radio" name="program_track" value="Web Engineering">
                                <span>Web Engineering</span>
                            </label>
                            <label class="choice-pill">
                                <input type="radio" name="program_track" value="AI &amp; Data Lab">
                                <span>AI &amp; Data Lab</span>
                            </label>
                            <label class="choice-pill">
                                <input type="radio" name="program_track" value="Cloud &amp; Security">
                                <span>Cloud &amp; Security</span>
                            </label>
                            <label class="choice-pill">
                                <input type="radio" name="program_track" value="Commute &amp; Campus Ops">
                                <span>Commute &amp; Campus Ops</span>
                            </label>
                        </div>
                        <div class="error-msg" role="alert" aria-live="polite"></div>
                    </div>

                    <!-- Add-ons (Checkboxes) -->
                    <div class="form-group full-span" data-field="addons">
                        <span class="group-label">Add-ons <span class="req">*</span> <small class="hint">(Select at least one)</small></span>
                        <div class="choice-grid">
                            <label class="choice-pill">
                                <input type="checkbox" name="addons[]" value="Lab Kit">
                                <span>Lab Kit</span>
                            </label>
                            <label class="choice-pill">
                                <input type="checkbox" name="addons[]" value="Certificate">
                                <span>Certificate</span>
                            </label>
                            <label class="choice-pill">
                                <input type="checkbox" name="addons[]" value="Commute Pass">
                                <span>Commute Pass</span>
                            </label>
                            <label class="choice-pill">
                                <input type="checkbox" name="addons[]" value="Mentor Review">
                                <span>Mentor Review</span>
                            </label>
                        </div>
                        <div class="error-msg" role="alert" aria-live="polite"></div>
                    </div>

                    <!-- Remarks / Notes -->
                    <div class="form-group full-span" data-field="remarks">
                        <label for="remarks">Remarks / Notes <span class="req">*</span></label>
                        <textarea
                            id="remarks"
                            name="remarks"
                            rows="4"
                            placeholder="Mention project interests, lab slot preferences, or any special notes..."
                            required
                        ></textarea>
                        <div class="error-msg" role="alert" aria-live="polite"></div>
                    </div>

                    <!-- Declaration -->
                    <div class="form-group full-span" data-field="declaration">
                        <label class="declaration-box">
                            <input type="checkbox" id="declaration" name="declaration" value="Agreed" required>
                            <span>
                                I hereby declare that all details provided above are accurate and authentic to the best of my knowledge for BCSL504 Web Technology Lab registration.
                            </span>
                        </label>
                        <div class="error-msg" role="alert" aria-live="polite"></div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Submit Registration</button>
                    <button type="reset" class="btn btn-secondary">Reset</button>
                </div>
            </form>
        </section>

        <footer class="editorial-footer">
            <p>&copy; <?php echo date('Y'); ?> Akshata PM &bull; BCSL504 Web Technology Lab</p>
        </footer>
    </main>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="form-check.js"></script>
</body>
</html>
