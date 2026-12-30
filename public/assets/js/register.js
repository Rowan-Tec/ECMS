document.addEventListener("DOMContentLoaded", function () {
    // Password visibility on Step 1
    const passwordInput = document.getElementById("password");
    const toggleButton = document.getElementById("togglePassword");

    if (passwordInput && toggleButton) {
        toggleButton.addEventListener("click", function () {
            const show = passwordInput.type === "password";
            passwordInput.type = show ? "text" : "password";
            toggleButton.textContent = show ? "Hide" : "Show";
            toggleButton.setAttribute("aria-pressed", String(show));
            toggleButton.setAttribute(
                "aria-label",
                show ? "Hide password" : "Show password"
            );
        });
    }

    // Step 2: Learner details
    const container = document.getElementById("learnersContainer");

    if (!container) return;

    const accountType = container.dataset.accountType;
    const accountName = container.dataset.accountName;
    const addButton = document.getElementById("addLearnerButton");

    const timetable = {
        7: "Saturday 08:10–09:10",
        8: "Saturday 09:15–10:15",
        9: "Saturday 10:20–11:20",
        10: "Saturday 11:25–12:25 · Sunday repeat 13:30–14:30",
        11: "Saturday 12:30–13:30 · Sunday repeat 14:30–15:30",
        12: "Saturday 13:35–15:35 · Sunday repeat 15:30–17:30",
    };

    const saved = Array.isArray(window.ecmsSavedLearners)
        ? window.ecmsSavedLearners
        : [];

    let learners = saved.length
        ? saved.map((learner) => ({
              full_name: learner.full_name || "",
              grade: String(learner.grade || "10"),
              school_name: learner.school_name || "",
          }))
        : [{
              full_name: accountType === "learner" ? accountName : "",
              grade: "10",
              school_name: "",
          }];

    if (accountType === "learner") {
        learners = learners.slice(0, 1);
        learners[0].full_name = accountName;
    }

    function render() {
        container.replaceChildren();

        learners.forEach((learner, index) => {
            const card = document.createElement("div");
            card.className = "learner-details-card";

            const heading = document.createElement("div");
            heading.className = "d-flex justify-content-between align-items-center mb-3";

            const title = document.createElement("strong");
            title.textContent = learners.length > 1
                ? `Learner ${index + 1}`
                : "Learner details";
            heading.appendChild(title);

            if (accountType === "parent" && learners.length > 1) {
                const remove = document.createElement("button");
                remove.type = "button";
                remove.className = "btn btn-sm btn-outline-danger";
                remove.textContent = "Remove";
                remove.addEventListener("click", () => {
                    learners.splice(index, 1);
                    render();
                });
                heading.appendChild(remove);
            }

            card.appendChild(heading);

            const nameLabel = document.createElement("label");
            nameLabel.className = "form-label";
            nameLabel.textContent = "Learner's full name";

            const name = document.createElement("input");
            name.type = "text";
            name.name = `learners[${index}][full_name]`;
            name.className = "form-control mb-3";
            name.placeholder = "e.g. Naledi Mokoena";
            name.value = learner.full_name;
            name.maxLength = 200;
            name.required = true;
            name.readOnly = accountType === "learner";
            name.addEventListener("input", () => {
                learner.full_name = name.value;
            });

            card.append(nameLabel, name);

            const row = document.createElement("div");
            row.className = "row g-3 mb-3";

            const gradeCol = document.createElement("div");
            gradeCol.className = "col-md-6";

            const gradeLabel = document.createElement("label");
            gradeLabel.className = "form-label";
            gradeLabel.textContent = "Learner's grade";

            const grade = document.createElement("select");
            grade.name = `learners[${index}][grade]`;
            grade.className = "form-select";
            grade.required = true;

            for (let value = 7; value <= 12; value++) {
                const option = document.createElement("option");
                option.value = value;
                option.textContent = `Grade ${value}`;
                option.selected = String(value) === learner.grade;
                grade.appendChild(option);
            }

            gradeCol.append(gradeLabel, grade);

            const subjectCol = document.createElement("div");
            subjectCol.className = "col-md-6";

            const subjectLabel = document.createElement("label");
            subjectLabel.className = "form-label";
            subjectLabel.textContent = "Subject";

            const subject = document.createElement("input");
            subject.type = "text";
            subject.className = "form-control";
            subject.value = "Mathematics";
            subject.readOnly = true;

            subjectCol.append(subjectLabel, subject);
            row.append(gradeCol, subjectCol);
            card.appendChild(row);

            const schoolLabel = document.createElement("label");
            schoolLabel.className = "form-label";
            schoolLabel.textContent = "School name";

            const school = document.createElement("input");
            school.type = "text";
            school.name = `learners[${index}][school_name]`;
            school.className = "form-control";
            school.placeholder = "e.g. Trinity Secondary School";
            school.value = learner.school_name;
            school.maxLength = 200;
            school.required = true;
            school.addEventListener("input", () => {
                learner.school_name = school.value;
            });

            card.append(schoolLabel, school);

            const schedule = document.createElement("div");
            schedule.className = "class-schedule-note mt-3";
            schedule.setAttribute("aria-live", "polite");

            function updateSchedule() {
                learner.grade = grade.value;
                schedule.textContent =
                    `Grade ${grade.value}: ${timetable[grade.value]}`;
            }

            grade.addEventListener("change", updateSchedule);
            updateSchedule();

            card.appendChild(schedule);
            container.appendChild(card);
        });

        if (addButton) {
            addButton.disabled = learners.length >= 10;
        }
    }

    if (addButton) {
        addButton.addEventListener("click", function () {
            if (learners.length >= 10) return;

            learners.push({
                full_name: "",
                grade: "10",
                school_name: "",
            });

            render();
        });
    }


    render();
});