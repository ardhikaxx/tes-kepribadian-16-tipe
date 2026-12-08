/* Interactive 48-Question Quiz Engine */
document.addEventListener('DOMContentLoaded', function () {
    const app = document.getElementById('quizApp');
    if (!app) {
        return;
    }

    const questions = JSON.parse(app.dataset.questions || '[]');
    const existingAnswers = JSON.parse(app.dataset.answers || '{}');
    const sessionUuid = app.dataset.sessionUuid;
    const answerUrl = app.dataset.answerUrl;
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const storageKey = 'petadiri_quiz_' + sessionUuid;

    let currentIndex = parseInt(app.dataset.startIndex || '0', 10);
    if (isNaN(currentIndex) || currentIndex < 0) {
        currentIndex = 0;
    }
    if (currentIndex >= questions.length) {
        currentIndex = Math.max(0, questions.length - 1);
    }

    // Sync local backup cleanly with database as primary source of truth
    const answers = Object.assign({}, existingAnswers);
    try {
        localStorage.setItem(storageKey, JSON.stringify({
            answers: answers,
            updatedAt: Date.now()
        }));
    } catch (e) {
        // Ignore storage quota errors
    }

    const stageEl = document.getElementById('quizStage');
    const numberEl = document.getElementById('quizQuestionNumber');
    const percentEl = document.getElementById('quizProgressPercent');
    const progressBarEl = document.getElementById('quizProgressBar');
    const statementEl = document.getElementById('quizStatementText');
    const prevBtn = document.getElementById('quizPrevBtn');
    const nextBtn = document.getElementById('quizNextBtn');
    const optionButtons = app.querySelectorAll('.likert-option-btn');
    const savingIndicator = document.getElementById('quizSavingStatus');

    let questionShownAt = Date.now();
    let isSubmitting = false;

    function countAnswered() {
        return Object.keys(answers).length;
    }

    function renderQuestion() {
        const question = questions[currentIndex];
        if (!question) {
            return;
        }

        const total = questions.length;
        const answered = countAnswered();
        const pct = total > 0 ? Math.round((answered / total) * 100) : 0;

        numberEl.textContent = 'Pernyataan ' + (currentIndex + 1) + ' dari ' + total;
        percentEl.textContent = pct + '% selesai (' + answered + '/' + total + ')';
        progressBarEl.style.width = pct + '%';
        statementEl.textContent = question.statement_text;

        const savedVal = answers[String(question.id)];
        optionButtons.forEach(function (btn) {
            const val = parseInt(btn.getAttribute('data-value'), 10);
            btn.classList.toggle('is-selected', savedVal !== undefined && Number(savedVal) === val);
            btn.disabled = isSubmitting;
        });

        if (prevBtn) {
            prevBtn.disabled = currentIndex === 0 || isSubmitting;
        }
        if (nextBtn) {
            const hasAnswerForCurrent = savedVal !== undefined;
            nextBtn.disabled = !hasAnswerForCurrent || isSubmitting;
            nextBtn.textContent = currentIndex === total - 1 ? 'Lanjut ke Personalisasi' : 'Berikutnya';
        }

        questionShownAt = Date.now();
    }

    async function submitAnswer(answerValue) {
        if (isSubmitting) {
            return;
        }

        const question = questions[currentIndex];
        if (!question) {
            return;
        }

        isSubmitting = true;
        const timeSpentMs = Math.max(0, Date.now() - questionShownAt);
        optionButtons.forEach(b => { b.disabled = true; });
        if (savingIndicator) {
            savingIndicator.classList.remove('d-none');
        }

        try {
            const response = await fetch(answerUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    question_id: question.id,
                    answer_value: answerValue,
                    time_spent_ms: timeSpentMs,
                    question_index: currentIndex
                })
            });

            if (!response.ok) {
                throw new Error('HTTP ' + response.status);
            }

            const data = await response.json();
            if (!data.ok) {
                throw new Error(data.message || 'Gagal menyimpan jawaban.');
            }

            answers[String(question.id)] = answerValue;
            try {
                localStorage.setItem(storageKey, JSON.stringify({
                    answers: answers,
                    updatedAt: Date.now()
                }));
            } catch (e) {}

            // Update selected state visually immediately
            optionButtons.forEach(function (btn) {
                const val = parseInt(btn.getAttribute('data-value'), 10);
                btn.classList.toggle('is-selected', val === answerValue);
            });

            // Smooth ~150ms transition before moving forward
            stageEl.classList.add('is-transitioning');
            setTimeout(function () {
                isSubmitting = false;
                if (savingIndicator) {
                    savingIndicator.classList.add('d-none');
                }

                if (data.checkpoint_url && [11, 23, 35].includes(currentIndex)) {
                    window.location.href = data.checkpoint_url;
                    return;
                }

                if (data.completed_questions && data.redirect_url) {
                    window.location.href = data.redirect_url;
                    return;
                }

                if (currentIndex < questions.length - 1) {
                    currentIndex++;
                    renderQuestion();
                }

                stageEl.classList.remove('is-transitioning');
            }, 150);
        } catch (err) {
            isSubmitting = false;
            optionButtons.forEach(b => { b.disabled = false; });
            if (savingIndicator) {
                savingIndicator.classList.add('d-none');
            }

            if (window.Swal) {
                Swal.fire({
                    icon: 'error',
                    title: 'Koneksi Terputus',
                    text: 'Jawaban belum berhasil disimpan ke server. Periksa koneksi internet Anda lalu pilih ulang jawaban.',
                    confirmButtonColor: '#285B45',
                    background: '#FFFDF8',
                    color: '#252C27'
                });
            }
        }
    }

    optionButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            const val = parseInt(btn.getAttribute('data-value'), 10);
            if (!isNaN(val)) {
                submitAnswer(val);
            }
        });
    });

    if (prevBtn) {
        prevBtn.addEventListener('click', function () {
            if (currentIndex > 0 && !isSubmitting) {
                stageEl.classList.add('is-transitioning');
                setTimeout(function () {
                    currentIndex--;
                    renderQuestion();
                    stageEl.classList.remove('is-transitioning');
                }, 150);
            }
        });
    }

    if (nextBtn) {
        nextBtn.addEventListener('click', function () {
            const q = questions[currentIndex];
            if (!q || answers[String(q.id)] === undefined || isSubmitting) {
                return;
            }
            if (currentIndex === questions.length - 1) {
                window.location.href = app.dataset.contextUrl;
                return;
            }
            stageEl.classList.add('is-transitioning');
            setTimeout(function () {
                currentIndex++;
                renderQuestion();
                stageEl.classList.remove('is-transitioning');
            }, 150);
        });
    }

    renderQuestion();
});
