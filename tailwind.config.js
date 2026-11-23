/** Tailwind config: design tokens copied 1:1 from the HTML template. */
const font = ["Inter", "var(--font-cjk)", "sans-serif"];

module.exports = {
	darkMode: "class",
	content: ["./wp-content/themes/richmond-fellowship/**/*.{php,js}"],
	theme: {
		extend: {
			colors: {
				"on-error-container": "#93000a", "on-tertiary-fixed-variant": "#245570", "background": "#fcfcfb",
				"on-secondary-fixed-variant": "#36603f", "surface-bright": "#fcfcfb", "surface-container": "#efefec",
				"secondary-container": "#cfe6d4", "on-primary-fixed-variant": "#8c3a24", "on-tertiary": "#ffffff",
				"inverse-on-surface": "#f3f2ef", "secondary-fixed-dim": "#b4d6bc", "surface-container-lowest": "#ffffff",
				"surface": "#fcfcfb", "on-secondary-container": "#1f4a2c", "on-surface-variant": "#5c5852",
				"surface-variant": "#e1e1dc", "primary-fixed": "#ffdfd4", "tertiary-container": "#4f87a8",
				"tertiary-fixed-dim": "#a9d0e6", "on-background": "#24211f", "surface-container-low": "#f6f6f4",
				"on-surface": "#24211f", "error-container": "#ffdad6", "on-tertiary-fixed": "#001e2d",
				"outline-variant": "#d3d0ca", "secondary": "#4f7a5c", "on-primary": "#ffffff", "tertiary": "#3d6f8f",
				"primary": "#b14f36", "primary-fixed-dim": "#f6b8a5", "on-primary-container": "#ffe5dc",
				"inverse-primary": "#f6b8a5", "inverse-surface": "#33302d", "surface-tint": "#d06f52", "error": "#ba1a1a",
				"tertiary-fixed": "#d6ebf7", "surface-container-high": "#e8e8e4", "on-primary-fixed": "#3d1206",
				"surface-container-highest": "#e1e1dc", "on-error": "#ffffff", "primary-container": "#d06f52",
				"on-secondary": "#ffffff", "surface-dim": "#d9d9d4", "on-tertiary-container": "#d8ecf8",
				"secondary-fixed": "#dcefe0", "outline": "#87827b", "on-secondary-fixed": "#0b2414",
			},
			borderRadius: { DEFAULT: "0.25rem", lg: "0.5rem", xl: "0.75rem", full: "9999px" },
			spacing: {
				"space-2xl": "4rem", "gutter": "1.5rem", "space-md": "1rem", "space-xl": "2.5rem",
				"margin-mobile": "1.25rem", "space-sm": "0.5rem", "margin": "3rem", "gutter-mobile": "1rem",
				"space-xs": "0.25rem", "space-lg": "1.5rem",
			},
			fontFamily: {
				"headline-lg-mobile": font, "quote-callout": font, "label-md": font, "headline-sm": font,
				"label-sm": font, "display-lg-mobile": font, "display-lg": font, "headline-md": font,
				"label-lg": font, "body-lg": font, "body-sm": font, "headline-lg": font, "body-md": font,
			},
			fontSize: {
				"headline-lg-mobile": ["24px", { lineHeight: "36px", fontWeight: "600" }],
				"quote-callout": ["19px", { lineHeight: "34px", letterSpacing: "0.015em", fontWeight: "400" }],
				"label-md": ["12px", { lineHeight: "18px", letterSpacing: "0.03em", fontWeight: "500" }],
				"headline-sm": ["20px", { lineHeight: "30px", fontWeight: "500" }],
				"label-sm": ["11px", { lineHeight: "16px", letterSpacing: "0.04em", fontWeight: "500" }],
				"display-lg-mobile": ["30px", { lineHeight: "44px", letterSpacing: "0.01em", fontWeight: "600" }],
				"display-lg": ["44px", { lineHeight: "60px", letterSpacing: "0.02em", fontWeight: "600" }],
				"headline-md": ["24px", { lineHeight: "36px", fontWeight: "500" }],
				"label-lg": ["14px", { lineHeight: "20px", letterSpacing: "0.02em", fontWeight: "500" }],
				"body-lg": ["17px", { lineHeight: "30px", fontWeight: "400" }],
				"body-sm": ["13px", { lineHeight: "20px", fontWeight: "400" }],
				"headline-lg": ["32px", { lineHeight: "46px", fontWeight: "600" }],
				"body-md": ["15px", { lineHeight: "26px", fontWeight: "400" }],
			},
		},
	},
};
