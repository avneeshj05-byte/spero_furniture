// js/chatbot.js
document.addEventListener('DOMContentLoaded', () => {
  const toggleBtn = document.getElementById('chatbotToggle');
  const windowEl = document.getElementById('chatbotWindow');
  const closeBtn = document.getElementById('closeChat');
  const chatBody = document.getElementById('chatBody');
  const faqButtons = document.querySelectorAll('.faq-btn');

  const faqData = {
    materials: "Our collections use ethically sourced European oak, forged steel, and premium Italian luxury textiles.",
    pricing: "Pieces range from $1,200 for individual chairs to $8,500+ for large custom dining sets.",
    customization: "Yes, we offer bespoke sizing, wood stains, and fabric options upon request.",
    delivery: "Standard pieces ship in 4-6 weeks. Custom orders take 10-14 weeks to handcraft.",
    maintenance: "Wood should be oiled twice a year. Textiles can be professionally dry-cleaned. A care kit is included with every purchase."
  };

  const toggleChat = () => {
    windowEl.classList.toggle('active');
  };

  toggleBtn.addEventListener('click', toggleChat);
  closeBtn.addEventListener('click', toggleChat);

  const addMessage = (text, isUser = false) => {
    const msgDiv = document.createElement('div');
    msgDiv.classList.add('message');
    msgDiv.classList.add(isUser ? 'user-message' : 'bot-message');
    msgDiv.textContent = text;
    chatBody.appendChild(msgDiv);
    chatBody.scrollTop = chatBody.scrollHeight; // Auto-scroll
  };

  faqButtons.forEach(btn => {
    btn.addEventListener('click', () => {
      const type = btn.getAttribute('data-faq');
      const question = btn.textContent;
      
      // Add user message
      addMessage(question, true);
      
      // Simulate typing delay
      setTimeout(() => {
        addMessage(faqData[type], false);
      }, 500); // 500ms delay for premium feel
    });
  });
});
