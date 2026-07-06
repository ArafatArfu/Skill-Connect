import { Header } from './components/Header';
import { Hero } from './components/Hero';
import { Stats } from './components/Stats';
import { FeaturedPrograms } from './components/FeaturedPrograms';
import { VolunteerCTA } from './components/VolunteerCTA';
import { Footer } from './components/Footer';
import { AuthPage } from './components/AuthPage';
import { useState } from 'react';

export default function App() {
  const [showAuth, setShowAuth] = useState(false);

  return (
    <div className="min-h-screen bg-white font-sans text-gray-800">
      <Header onLoginClick={() => setShowAuth(true)} />
      {showAuth ? (
        <AuthPage onClose={() => setShowAuth(false)} />
      ) : (
        <>
          <main>
            <Hero />
            <Stats />
            <FeaturedPrograms />
            <VolunteerCTA />
          </main>
          <Footer />
        </>
      )}
    </div>
  );
}
