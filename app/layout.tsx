import type { Metadata } from "next";
import "./globals.css";

export const metadata: Metadata = {
  title: "合同会社dramatic｜SNS運用・動画制作",
  description: "SNS運用コンサルティングと動画制作で、ブランドの物語を届けます。",
  icons: {
    icon: "/favicon.svg",
    shortcut: "/favicon.svg",
  },
  openGraph: {
    title: "合同会社dramatic｜SNS運用・動画制作",
    description: "まだ見ぬ物語を、画面の向こうへ。SNS運用と動画制作を一気通貫で支援します。",
    type: "website",
    images: [{ url: "/og.png", width: 1200, height: 630, alt: "合同会社dramatic" }],
  },
  twitter: {
    card: "summary_large_image",
    title: "合同会社dramatic｜SNS運用・動画制作",
    description: "まだ見ぬ物語を、画面の向こうへ。",
    images: ["/og.png"],
  },
};

export default function RootLayout({
  children,
}: Readonly<{
  children: React.ReactNode;
}>) {
  return (
    <html lang="ja"><body>{children}</body></html>
  );
}
