<?php
/**
 * Shared form for "Add Employee" and "Edit Employee".
 * The calling page must provide: $values, $errors, $departments and $submitLabel.
 */
?>
<form method="post" action="" novalidate>
    <?= csrfField() ?>

    <?php if (!empty($errors['form'])): ?>
        <div class="alert alert-error"><p><?= e($errors['form']) ?></p></div>
    <?php endif; ?>

    <div class="form-grid">
        <div class="form-group">
            <label for="name">Full name <span class="required">*</span></label>
            <input type="text" id="name" name="name" maxlength="100"
                   value="<?= e($values['name']) ?>" class="<?= invalidClass($errors, 'name') ?>">
            <?= fieldError($errors, 'name') ?>
        </div>

        <div class="form-group">
            <label for="email">Email <span class="required">*</span></label>
            <input type="email" id="email" name="email" maxlength="150"
                   value="<?= e($values['email']) ?>" class="<?= invalidClass($errors, 'email') ?>">
            <?= fieldError($errors, 'email') ?>
        </div>

        <div class="form-group">
            <label for="mobile">Mobile number <span class="required">*</span></label>
            <input type="text" id="mobile" name="mobile" maxlength="10" inputmode="numeric"
                   placeholder="10 digits" value="<?= e($values['mobile']) ?>"
                   class="<?= invalidClass($errors, 'mobile') ?>">
            <?= fieldError($errors, 'mobile') ?>
        </div>

        <div class="form-group">
            <label for="department_id">Department <span class="required">*</span></label>
            <select id="department_id" name="department_id" class="<?= invalidClass($errors, 'department_id') ?>">
                <option value="">-- Select department --</option>
                <?php foreach ($departments as $department): ?>
                    <option value="<?= (int) $department['id'] ?>"
                        <?= ((int) $values['department_id'] === (int) $department['id']) ? 'selected' : '' ?>>
                        <?= e($department['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?= fieldError($errors, 'department_id') ?>
        </div>

        <div class="form-group">
            <label for="designation">Designation <span class="required">*</span></label>
            <input type="text" id="designation" name="designation" maxlength="100"
                   value="<?= e($values['designation']) ?>" class="<?= invalidClass($errors, 'designation') ?>">
            <?= fieldError($errors, 'designation') ?>
        </div>

        <div class="form-group">
            <label for="salary">Salary <span class="required">*</span></label>
            <input type="number" id="salary" name="salary" step="0.01" min="0.01"
                   value="<?= e($values['salary']) ?>" class="<?= invalidClass($errors, 'salary') ?>">
            <?= fieldError($errors, 'salary') ?>
        </div>

        <div class="form-group">
            <label for="joining_date">Joining date <span class="required">*</span></label>
            <input type="date" id="joining_date" name="joining_date"
                   value="<?= e($values['joining_date']) ?>" class="<?= invalidClass($errors, 'joining_date') ?>">
            <?= fieldError($errors, 'joining_date') ?>
        </div>

        <div class="form-group">
            <label for="status">Status <span class="required">*</span></label>
            <select id="status" name="status" class="<?= invalidClass($errors, 'status') ?>">
                <?php foreach (['Active', 'Inactive'] as $option): ?>
                    <option value="<?= e($option) ?>" <?= $values['status'] === $option ? 'selected' : '' ?>>
                        <?= e($option) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?= fieldError($errors, 'status') ?>
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary"><?= e($submitLabel) ?></button>
        <a class="btn btn-secondary" href="index.php">Cancel</a>
    </div>
</form>
