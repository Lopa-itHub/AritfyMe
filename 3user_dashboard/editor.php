<?php
include_once "../navbar.php";
include "../dbConnect.php";

if (!isset($_GET['id'])) {
    die("Error: Template ID missing.");
}

$template_id = intval($_GET['id']);

$qry = "SELECT * FROM templates WHERE id=?";
$stmt = $con->prepare($qry);
$stmt->bind_param("i", $template_id);
$stmt->execute();
$res = $stmt->get_result();
$template = $res->fetch_assoc();

$folder = "../templates/" . $template['folder_name']; 
$templateHTML = $folder . "/" . $template['template_file'];
$schemaJSON   = $folder . "/" . $template['schema_file'];
?>

<style>
    /* PAGE BACKGROUND */
body {
    background: #f4f8ff !important;
}

/* HEADER */
.editor-header {
    background: white;
    border-bottom: 1px solid #d9e6ff;
}

.section-title {
    font-size: 20px;
    font-weight: 600;
    color: #226dbf;
    margin-bottom: 15px;
}

/* LAYOUT */
.editor-layout {
    padding: 20px 40px;
}

/* PREVIEW SECTION */
.preview-container {
    padding-right: 25px;
}

.iframe-wrapper {
    width: 100%;
    background: white;
    border-radius: 12px;
    border: 1px solid #e0e8ff;
    padding: 10px;
    height: 85vh;
}

#previewFrame {
    width: 100%;
    height: 100%;
    border: none;
}

/* FORM SECTION */
.form-container {
    margin-top: 6vh;
    background: white;
    padding: 20px;
    border-radius: 14px;
    border: 1px solid #e0e8ff;
    height: 87vh;
    overflow-y: auto;
}

.edit-form-box label {
    font-weight: 600;
}

/* BUTTONS */
.btn-primary {
    background: linear-gradient(135deg, #008cff, #3db7ff);
    border: none;
}

.btn-primary:hover {
    opacity: 0.85;
}

/* SCROLLBAR */
.form-container::-webkit-scrollbar {
    width: 6px;
}
.form-container::-webkit-scrollbar-thumb {
    background: #c7d8ff;
    border-radius: 10px;
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .editor-layout {
        padding: 20px;
    }
    .preview-container {
        padding-right: 0;
    }
}

</style>

<div class="editor-page container-fluid">

    <!-- Header Buttons -->
    <div class="editor-header d-flex justify-content-between align-items-center px-4 py-3">
        <h3 class="fw-bold text-primary">Template Editor</h3>
        
        <div>
            <button class="btn btn-primary me-2" onclick="downloadPDF()">
                <i class="bi bi-cloud-download"></i> Download PDF
            </button>
        </div>
    </div>

    <div class="row editor-layout">

        <!-- Live Preview Section -->
        <div class="col-md-8 preview-container">
            <h4 class="section-title">Live Preview</h4>

            <div class="iframe-wrapper shadow-sm">
                <iframe id="previewFrame"></iframe>
            </div>
        </div>

        <!-- Edit Form Section -->
        <div class="col-md-4 form-container">
            <h4 class="section-title">Edit Information</h4>

            <form id="editForm" class="edit-form-box"></form>

        </div>
    </div>
</div>

<script>
    let formData = {}; 

    $(document).ready(function() {

        $("#previewFrame").attr("src", "<?php echo $templateHTML; ?>");

        $.getJSON("<?php echo $schemaJSON; ?>", function(schema) {

            schema.fields.forEach(field => {
                let html = "";

                if (field.type === "text") {
                    html = `
                        <label class="form-label">${field.label}</label>
                        <input type="text" class="form-control mb-3"
                            onkeyup="updateField('${field.id}', this.value)">
                    `;
                }

                if (field.type === "textarea") {
                    html = `
                        <label class="form-label">${field.label}</label>
                        <textarea class="form-control mb-3"
                            onkeyup="updateField('${field.id}', this.value)"></textarea>
                    `;
                }

                if (field.type === "image") {
                    html = `
                        <label class="form-label">${field.label}</label>
                        <input type="file" class="form-control mb-3" accept="image/*"
                            onchange="updateImageField('${field.id}', event)">
                    `;
                }

                $("#editForm").append(html);
            });
        });
    });

    function updateField(key, value) {
        formData[key] = value;
        let doc = document.getElementById("previewFrame").contentWindow.document;

        if (key === "projects") {
            try {
                let data = JSON.parse(value);
                formData[key] = data;

                let html = "";
                data.forEach(p => {
                    html += `
                        <li style="margin-bottom:10px;">
                            <h3 class="righth3">${p.title}</h3>
                            <p>${p.description}</p>
                        </li>
                    `;
                });

                $(doc).find("[data-key='projects']").html(html);
            } catch(e) {
                console.log("Invalid JSON");
            }
            return;
        }

        if (["skills", "languages", "education"].includes(key)) {
            let items = value.split(",").map(i => i.trim()).filter(i => i !== "");
            let html = items.map(i => `<li>${i}</li>`).join("");
            $(doc).find("[data-key='"+key+"']").html(html);
            return;
        }

        let el = $(doc).find("[data-key='"+key+"']");
        if (el.length) {
            el[0].textContent = value;
        }
    }

    function updateImageField(key, event) {
        let file = event.target.files[0];
        let reader = new FileReader();

        reader.onload = function() {
            let doc = document.getElementById("previewFrame").contentWindow.document;
            let el = $(doc).find("[data-key='"+key+"']");
            el.attr("src", reader.result);
        };

        reader.readAsDataURL(file);
    }

    async function downloadPDF() {

        const iframe = document.getElementById("previewFrame");
        const doc = iframe.contentWindow.document;

        const A4 = doc.querySelector("#A4");

        const cleanHtml = `
            <!DOCTYPE html>
            <html>
            <head><meta charset='UTF-8'></head>
            <body>${A4.outerHTML}</body>
            </html>
        `;

        let form = document.createElement("form");
        form.method = "POST";
        form.action = "../download.php?id=<?php echo $template_id; ?>";

        let input = document.createElement("input");
        input.type = "hidden";
        input.name = "cleanHtml";
        input.value = cleanHtml;

        form.appendChild(input);
        document.body.appendChild(form);
        form.submit();
    }
</script>

<?php include_once "../footer.php"; ?>
