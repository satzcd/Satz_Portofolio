import { useEffect, useState } from 'react';
import { Navbar } from './components/Navbar';
import { HeroSection } from './components/HeroSection';
import { HighlightsStrip } from './components/HighlightsStrip';
import { ProjectsSection } from './components/ProjectsSection';
import { SkillsSection } from './components/SkillsSection';
import { CredentialsSection } from './components/CredentialsSection';
import { ContactSection } from './components/ContactSection';
import { Footer } from './components/Footer';
import { CvModal } from './components/CvModal';
import { initializeScrollEffects } from './scrollEffects';

export function App() {
  const [cvModalOpen, setCvModalOpen] = useState(false);

  useEffect(() => initializeScrollEffects(), []);

  return (
    <div className="min-h-screen flex flex-col bg-dark-surface text-dark-on-surface">
      <Navbar />

      <main id="top" className="flex-1">
        <HeroSection onOpenCvModal={() => setCvModalOpen(true)} />
        <HighlightsStrip />
        <ProjectsSection />
        <SkillsSection />
        <CredentialsSection />
        <ContactSection />
      </main>

      <Footer />

      <CvModal isOpen={cvModalOpen} onClose={() => setCvModalOpen(false)} />
    </div>
  );
}

export default App;
