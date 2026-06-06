import type { Metadata } from "next";
import PatientPortal from "./_components/PatientPortal";

export const metadata: Metadata = {
  title: "OrthoFlow — Patient Portal",
  description:
    "Premium orthodontic patient portal — treatment timeline, progress, and bookings.",
};

export default function OrthoFlowHomePage() {
  return <PatientPortal />;
}
