<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

    
    <!DOCTYPE html>
<html>
<head>
    <title>CV Generator</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="container mt-5">
    <h2 class="mb-4">Create Your CV</h2>
    <form action="<?= base_url('cv/generate') ?>" method="post" class="row g-3">

        <!-- Personal Info -->
        <div class="col-md-6">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control">
        </div>

        <!-- Education Section -->
        <div class="col-12">
            <label class="form-label">Education</label>
            <div id="education-fields">
                <input type="text" name="education[]" class="form-control mb-2" placeholder="e.g. BSc Computer Science, XYZ University">
            </div>
            <button type="button" class="btn btn-sm btn-outline-primary" onclick="addField('education-fields','education[]')">Add More</button>
        </div>

        <!-- Experience Section -->
        <div class="col-12">
            <label class="form-label">Experience</label>
            <div id="experience-fields">
                <textarea name="experience[]" class="form-control mb-2" placeholder="Job role, company, years"></textarea>
            </div>
            <button type="button" class="btn btn-sm btn-outline-primary" onclick="addField('experience-fields','experience[]','textarea')">Add More</button>
        </div>

        <!-- Projects Section -->
        <div class="col-12">
            <label class="form-label">Projects</label>
            <div id="projects-fields">
                <textarea name="projects[]" class="form-control mb-2" placeholder="Project name and description"></textarea>
            </div>
            <button type="button" class="btn btn-sm btn-outline-primary" onclick="addField('projects-fields','projects[]','textarea')">Add More</button>
        </div>

        <!-- References Section -->
        <div class="col-12">
            <label class="form-label">References</label>
            <div id="references-fields">
                <input type="text" name="references[]" class="form-control mb-2" placeholder="e.g. John Doe, Manager at ABC Corp">
            </div>
            <button type="button" class="btn btn-sm btn-outline-primary" onclick="addField('references-fields','references[]')">Add More</button>
        </div>

        <!-- Template Selection -->
        <div class="col-12">
            <label class="form-label">Template</label>
            <select name="template" class="form-select">
                <option value="template1">Template 1</option>
                <option value="template2">Template 2</option>
            </select>
        </div>

        <!-- Submit -->
        <div class="col-12">
            <button type="submit" class="btn btn-success">Generate CV</button>
        </div>
    </form>

    <script>
        function addField(containerId, fieldName, type='input') {
            let container = document.getElementById(containerId);
            let field;
            if(type === 'textarea') {
                field = document.createElement('textarea');
                field.className = 'form-control mb-2';
                field.name = fieldName;
            } else {
                field = document.createElement('input');
                field.type = 'text';
                field.className = 'form-control mb-2';
                field.name = fieldName;
            }
            container.appendChild(field);
        }
    </script>
</body>
</html>

<?= $this->endSection() ?>
