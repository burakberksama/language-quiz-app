import { useState, useEffect } from 'react'
import axios from 'axios'
import './App.css'

const API_URL = 'http://127.0.0.1:8000/api'

function App() {
  const [sections, setSections] = useState([])
  const [selectedSection, setSelectedSection] = useState(null)
  const [currentQuestionIndex, setCurrentQuestionIndex] = useState(0)
  const [feedback, setFeedback] = useState(null)
  const [loading, setLoading] = useState(true)

  const [correctAnswers, setCorrectAnswers] = useState(0)
  const [wrongAnswers, setWrongAnswers] = useState(0)
  const [showResultModal, setShowResultModal] = useState(false)

  const [shuffledAnswers, setShuffledAnswers] = useState([])

  useEffect(() => {
    fetchSections()
  }, [])

  const fetchSections = async () => {
    try {
      const response = await axios.get(`${API_URL}/sections`)
      setSections(response.data)
      setLoading(false)
    } catch (error) {
      console.error('Bölümler yüklenemedi:', error)
      setLoading(false)
    }
  }

  const shuffleArray = (array) => {
    const newArray = [...array]
    for (let i = newArray.length - 1; i > 0; i--) {
      const j = Math.floor(Math.random() * (i + 1));
      [newArray[i], newArray[j]] = [newArray[j], newArray[i]]
    }
    return newArray
  }

  const selectSection = async (sectionId) => {
    try {
      const response = await axios.get(`${API_URL}/sections/${sectionId}`)
      setSelectedSection(response.data)
      setCurrentQuestionIndex(0)
      setFeedback(null)
      setCorrectAnswers(0)
      setWrongAnswers(0)
      setShowResultModal(false)

      if (response.data.questions && response.data.questions[0]) {
        setShuffledAnswers(shuffleArray(response.data.questions[0].answers))
      }
    } catch (error) {
      console.error('Sorular yüklenemedi:', error)
    }
  }

  const checkAnswer = async (answerId) => {
    const question = selectedSection.questions[currentQuestionIndex]
    try {
      const response = await axios.post(
        `${API_URL}/questions/${question.id}/check-answer`,
        { answer_id: answerId }
      )
      setFeedback(response.data)

      if (response.data.is_correct) {
        setCorrectAnswers(correctAnswers + 1)
      } else {
        setWrongAnswers(wrongAnswers + 1)
      }
    } catch (error) {
      console.error('Cevap kontrol edilemedi:', error)
    }
  }

  const nextQuestion = () => {
    if (currentQuestionIndex < selectedSection.questions.length - 1) {
      const nextIndex = currentQuestionIndex + 1
      setCurrentQuestionIndex(nextIndex)
      setFeedback(null)

      if (selectedSection.questions[nextIndex]) {
        setShuffledAnswers(shuffleArray(selectedSection.questions[nextIndex].answers))
      }
    } else {
      setShowResultModal(true)
    }
  }

  const finishQuiz = () => {
    setSelectedSection(null)
    setFeedback(null)
    setShowResultModal(false)
    setCorrectAnswers(0)
    setWrongAnswers(0)
    setShuffledAnswers([])
  }

  if (!selectedSection) {
    return (
      <>
        <div className="container">
          <h1>🎓 Dil Öğrenme Quiz Uygulaması 🎓</h1>

          {loading ? (
            <p className="loading-text">Yükleniyor...</p>
          ) : (
            <div className="sections-grid">
              {sections.map((section) => (
                <div
                  key={section.id}
                  className="section-card"
                  onClick={() => selectSection(section.id)}
                >
                  <h2>{section.title}</h2>
                  <p>{section.description}</p>
                  <span className="badge">{section.level}</span>
                  <p className="question-count">
                    {section.questions_count} Soru
                  </p>
                </div>
              ))}
            </div>
          )}
        </div>
      </>
    )
  }

  const currentQuestion = selectedSection.questions[currentQuestionIndex]
  const totalQuestions = selectedSection.questions.length

  return (
    <>
      <div className="container">
        <button
          className="back-button"
          onClick={() => {
            setSelectedSection(null)
            setFeedback(null)
            setCorrectAnswers(0)
            setWrongAnswers(0)
            setShuffledAnswers([])
          }}
        >
          ← Geri
        </button>

        <h1>{selectedSection.title}</h1>
        <p className="progress">
          Soru {currentQuestionIndex + 1} / {totalQuestions}
        </p>

        <div className="score-board">
          <span className="score-item correct">✓ Doğru: {correctAnswers}</span>
          <span className="score-item wrong">✗ Yanlış: {wrongAnswers}</span>
        </div>

        <div className="question-card">
          <h2>{currentQuestion.question_text}</h2>

          <div className="answers">
            {shuffledAnswers.map((answer) => (
              <button
                key={answer.id}
                className="answer-button"
                onClick={() => checkAnswer(answer.id)}
                disabled={feedback !== null}
              >
                {answer.answer_text}
              </button>
            ))}
          </div>

          {feedback && (
            <div className={`feedback ${feedback.is_correct ? 'correct' : 'wrong'}`}>
              <p>{feedback.message}</p>
              <button className="next-button" onClick={nextQuestion}>
                {currentQuestionIndex < totalQuestions - 1
                  ? 'Sonraki Soru →'
                  : 'Sonuçları Gör 🎉'}
              </button>
            </div>
          )}
        </div>

        {showResultModal && (
          <div className="modal-overlay" onClick={finishQuiz}>
            <div className="modal-content" onClick={(e) => e.stopPropagation()}>
              <div className="modal-header">
                <h2>🎉 Quiz Tamamlandı!</h2>
              </div>

              <div className="modal-body">
                <div className="result-summary">
                  <div className="result-item">
                    <span className="result-label">Toplam Soru:</span>
                    <span className="result-value">{totalQuestions}</span>
                  </div>
                  <div className="result-item success">
                    <span className="result-label">✓ Doğru:</span>
                    <span className="result-value">{correctAnswers}</span>
                  </div>
                  <div className="result-item error">
                    <span className="result-label">✗ Yanlış:</span>
                    <span className="result-value">{wrongAnswers}</span>
                  </div>
                  <div className="result-item highlight">
                    <span className="result-label">Başarı Oranı:</span>
                    <span className="result-value">
                      {Math.round((correctAnswers / totalQuestions) * 100)}%
                    </span>
                  </div>
                </div>

                <div className="result-message">
                  {correctAnswers === totalQuestions && (
                    <p className="perfect">🌟 Mükemmel! Tüm soruları doğru yanıtladın! 🌟</p>
                  )}
                  {correctAnswers >= totalQuestions * 0.7 && correctAnswers < totalQuestions && (
                    <p className="great">🎊 Harika! Çok iyi bir performans! 🎊</p>
                  )}
                  {correctAnswers >= totalQuestions * 0.5 && correctAnswers < totalQuestions * 0.7 && (
                    <p className="good">👏 İyi! Pratik yaparak daha da gelişebilirsin! 👏</p>
                  )}
                  {correctAnswers < totalQuestions * 0.5 && (
                    <p className="try-again">💪 Tekrar dene! Başarabilirsin! 💪</p>
                  )}
                </div>
              </div>

              <div className="modal-footer">
                <button className="modal-button primary" onClick={finishQuiz}>
                  Ana Sayfaya Dön
                </button>
                <button
                  className="modal-button secondary"
                  onClick={() => {
                    setShowResultModal(false)
                    selectSection(selectedSection.id)
                  }}
                >
                  Tekrar Dene
                </button>
              </div>
            </div>
          </div>
        )}
      </div>
    </>
  )
}

export default App