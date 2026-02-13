# DVC Frontend Internship Submission

Hey there! 👋 I'm Anubhav Singh, and this is my solution for the DVC Frontend Developer Internship Assessment. I've spent the last couple of days working through these challenges, and I've tried to keep the code clean, modular, and—most importantly—responsive across the board.

**A bit about me:**

- **Email:** anubhavsiingh3024@gmail.com
- **GitHub:** [Anubhav3024](https://github.com/Anubhav3024)
- **LinkedIn:** [Anubhav Singh](https://www.linkedin.com/in/anubhav-singh-351967381/)

---

## 🚀 The Project Setup

I've organized everything into three main folders so you can easily jump between the questions. Each folder is pretty much self-contained.

- `question1/`: The Product Card (HTML/CSS/JS)
- `question2/`: The WordPress Testimonials Plugin (PHP)
- `question3/`: The Weather Dashboard (HTML/CSS/JS)

### Live Demos

- [Click here for Product Card Demo]
- [Click here for WP Plugin Demo] (If hosted)
- [Click here for Weather App Demo]

---

## 🛒 Q1: Making a Product Card that actually feels good

For the first task, I wanted to build a product card that wasn't just a static box. I went with a **Mobile-First** approach because, let’s be honest, that’s where most people will see it.

**How I approached it:**
Instead of just throwing CSS at it, I used Flexbox and Grid to make sure the layout shifts smoothly from a vertical stack on your phone to a nice side-by-side view on a laptop. I also spent some time on the "state"—I wrote a little Vanilla JS logic to handle the image gallery and that quantity selector (limited it to 1-10 so people don't try to buy 1,000 items at once!).

I also made sure to include a "Toast" notification when you hit 'Add to Cart'. It's those little details that make a UI feel alive.

---

## 🔌 Q2: A "No-Nonsense" WordPress Testimonials Plugin

I’m a big fan of keeping plugins lightweight. For this one, I decided to pack everything into a single PHP file to make it super easy to install and test.

**What's under the hood:**
I registered a custom post type called `testimonials` and added some custom meta boxes for things like the client’s company and their rating. I also made sure to use nonces and sanitization—security shouldn't be an afterthought.

For the frontend, I wrote a custom shortcode `[testimonials]`. I actually avoided using jQuery for the slider; I wrote a small, pure JavaScript carousel instead. It’s faster and doesn't rely on extra bulk.

---

## ☁️ Q3: Building the Weather Dashboard

This was probably my favorite part. I wanted to build something that looked "Premium," so I went with a **Glassmorphism** design.

**The Experience:**
I used the OpenWeatherMap API to get the data. I implemented `async/await` to fetch both the current weather and the 5-day forecast at the same time. While the data is loading, you'll see a custom "Earth Loader" I built—staring at a blank screen is never fun.

I also added a day/night theme switch. If it's night time where you are, the dashboard reflects that. It's those micro-interactions that I think make a project stand out.

---

## 📝 Final Thoughts

- **Compatibility:** I've tested this on Chrome, Firefox, and Edge.
- **Code Style:** I tried to keep my comments helpful but not overbearing. The code should mostly speak for itself.
- **Tools:** Just pure HTML, CSS, and JS (and PHP for the WP bit). No heavy frameworks, just clean code.

Thanks for taking the time to check out my work! I'm really looking forward to hearing what you think.

Cheers,
Anubhav
