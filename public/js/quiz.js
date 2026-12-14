/* Interactive 60-Pair (A/B) Quiz Engine integrated with TipekamuMBTI */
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
    const storageKey = 'tipekamu_quiz_' + sessionUuid;

    let currentIndex = parseInt(app.dataset.startIndex || '0', 10);
    if (isNaN(currentIndex) || currentIndex < 0) {
        currentIndex = 0;
    }
    if (currentIndex >= questions.length) {
        currentIndex = Math.max(0, questions.length - 1);
    }

    const answers = Object.assign({}, existingAnswers);
    try {
        localStorage.setItem(storageKey, JSON.stringify({
            answers: answers,
            updatedAt: Date.now()
        }));
    } catch (e) {}

    const stageEl = document.getElementById('quizStage');
    const numberEl = document.getElementById('quizQuestionNumber');
    const groupBadgeEl = document.getElementById('quizGroupBadge');
    const percentEl = document.getElementById('quizProgressPercent');
    const progressBarEl = document.getElementById('quizProgressBar');
    const textAEl = app.querySelector('[data-choice-text="A"]');
    const textBEl = app.querySelector('[data-choice-text="B"]');
    const prevBtn = document.getElementById('quizPrevBtn');
    const nextBtn = document.getElementById('quizNextBtn');
    const optionButtons = app.querySelectorAll('.ab-choice-card');
    const savingIndicator = document.getElementById('quizSavingStatus');

    const groupLabels = {
        EI: 'Kelompok 1 · Arah Energi (E / I)',
        SN: 'Kelompok 2 · Menyerap Informasi (S / N)',
        TF: 'Kelompok 3 · Mengambil Keputusan (T / F)',
        JP: 'Kelompok 4 · Mengatur Hidup (J / P)'
    };

    let questionShownAt = Date.now();
    let isSubmitting = false;

    function countAnswered() {
        return Object.keys(answers).length;
    }

    function buildOrderedAnswersArray() {
        return questions.map(function (q) {
            const val = answers[String(q.id)];
            return (val === 'A' || val === 'B') ? val : null;
        });
    }

    function validateBeforeFinish(fallbackRedirectUrl) {
        if (typeof TipekamuMBTI !== 'undefined' && questions.length === 60) {
            try {
                TipekamuMBTI.dariJawaban(buildOrderedAnswersArray());
                window.location.href = fallbackRedirectUrl;
                return;
            } catch (err) {
                const firstMissing = questions.findIndex(function (q) {
                    const v = answers[String(q.id)];
                    return v !== 'A' && v !== 'B';
                });
                if (firstMissing !== -1) {
                    currentIndex = firstMissing;
                    renderQuestion();
                }
                if (window.Swal) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Jawaban Belum Lengkap',
                        text: err.message || 'Lengkapi seluruh 60 soal sebelum melihat hasil.',
                        confirmButtonColor: '#6C4CF1',
                        background: '#FFFFFF',
                        color: '#1F1B3A'
                    });
                }
                return;
            }
        }
        window.location.href = fallbackRedirectUrl;
    }

    function renderQuestion() {
        const question = questions[currentIndex];
        if (!question) {
            return;
        }

        const total = questions.length;
        const answered = countAnswered();
        const pct = total > 0 ? Math.round((answered / total) * 100) : 0;

        numberEl.textContent = 'Soal ' + (currentIndex + 1) + ' dari ' + total;
        if (groupBadgeEl) {
            groupBadgeEl.textContent = groupLabels[question.dimension_code] || question.dimension_code;
        }
        percentEl.textContent = pct + '% selesai (' + answered + '/' + total + ')';
        progressBarEl.style.width = pct + '%';

        if (textAEl) {
            textAEl.textContent = question.statement_a || question.statement_text || '';
        }
        if (textBEl) {
            textBEl.textContent = question.statement_b || '';
        }

        const savedChoice = answers[String(question.id)];
        optionButtons.forEach(function (btn) {
            const choice = btn.getAttribute('data-choice');
            const selected = savedChoice !== undefined && String(savedChoice).toUpperCase() === choice;
            btn.classList.toggle('is-selected', selected);
            btn.setAttribute('aria-pressed', selected ? 'true' : 'false');
            btn.disabled = isSubmitting;
        });

        if (prevBtn) {
            prevBtn.disabled = currentIndex === 0 || isSubmitting;
        }
        if (nextBtn) {
            const hasAnswerForCurrent = savedChoice === 'A' || savedChoice === 'B';
            nextBtn.disabled = !hasAnswerForCurrent || isSubmitting;
            nextBtn.textContent = currentIndex === total - 1 ? 'Lanjut ke Personalisasi' : 'Berikutnya';
        }

        questionShownAt = Date.now();
    }

    async function submitAnswer(choice) {
        if (isSubmitting) {
            return;
        }

        const question = questions[currentIndex];
        if (!question) {
            return;
        }

        isSubmitting = true;
        const timeSpentMs = Math.max(0, Date.now() - questionShownAt);
        optionButtons.forEach(function (b) { b.disabled = true; });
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
                    answer_choice: choice,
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

            answers[String(question.id)] = choice;
            try {
                localStorage.setItem(storageKey, JSON.stringify({
                    answers: answers,
                    updatedAt: Date.now()
                }));
            } catch (e) {}

            optionButtons.forEach(function (btn) {
                const btnChoice = btn.getAttribute('data-choice');
                btn.classList.toggle('is-selected', btnChoice === choice);
            });

            stageEl.classList.add('is-transitioning');
            setTimeout(function () {
                isSubmitting = false;
                if (savingIndicator) {
                    savingIndicator.classList.add('d-none');
                }

                if (data.checkpoint_url && [14, 29, 44].includes(currentIndex)) {
                    window.location.href = data.checkpoint_url;
                    return;
                }

                if (data.completed_questions && data.redirect_url) {
                    validateBeforeFinish(data.redirect_url);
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
            optionButtons.forEach(function (b) { b.disabled = false; });
            if (savingIndicator) {
                savingIndicator.classList.add('d-none');
            }

            if (window.Swal) {
                Swal.fire({
                    icon: 'error',
                    title: 'Koneksi Terputus',
                    text: 'Jawaban belum berhasil disimpan ke server. Periksa koneksi internet Anda lalu pilih ulang jawaban.',
                    confirmButtonColor: '#6C4CF1',
                    background: '#FFFFFF',
                    color: '#1F1B3A'
                });
            }
        }
    }

    optionButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            const choice = btn.getAttribute('data-choice');
            if (choice === 'A' || choice === 'B') {
                submitAnswer(choice);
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
            const val = q ? answers[String(q.id)] : null;
            if (!q || (val !== 'A' && val !== 'B') || isSubmitting) {
                return;
            }
            if (currentIndex === questions.length - 1) {
                validateBeforeFinish(app.dataset.contextUrl);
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
