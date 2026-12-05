const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches

/**
 * Resizes a full-screen canvas to the screen, taking the pixel density into account so it stays crisp on phones.
 */
function fitCanvas(canvas: HTMLCanvasElement): CanvasRenderingContext2D {
	const context = canvas.getContext('2d')!
	const resize = () => {
		const ratio = window.devicePixelRatio || 1
		canvas.width = window.innerWidth * ratio
		canvas.height = window.innerHeight * ratio
		context.setTransform(ratio, 0, 0, ratio, 0, 0)
	}

	resize()
	window.addEventListener('resize', resize)

	return context
}

// Snow

interface Flake {
	x: number
	y: number
	radius: number
	speed: number
	drift: number
	phase: number
}

function startSnow(canvas: HTMLCanvasElement): void {
	const context = fitCanvas(canvas)
	const amount = Math.min(140, Math.round(window.innerWidth / 4))

	const createFlake = (y?: number): Flake => ({
		x: Math.random() * window.innerWidth,
		y: y ?? Math.random() * window.innerHeight,
		radius: Math.random() * 2.4 + 0.6,
		speed: Math.random() * 0.6 + 0.3,
		drift: Math.random() * 0.6 + 0.2,
		phase: Math.random() * Math.PI * 2,
	})

	const flakes = Array.from({ length: amount }, () => createFlake())

	const draw = (time: number) => {
		context.clearRect(0, 0, window.innerWidth, window.innerHeight)
		context.fillStyle = 'rgba(255, 255, 255, 0.85)'

		for (const flake of flakes) {
			// Bigger flakes are closer, so they fall faster
			flake.y += flake.speed * (flake.radius / 1.5)
			flake.x += Math.sin(time / 1200 + flake.phase) * flake.drift

			if (flake.y > window.innerHeight + 5) {
				Object.assign(flake, createFlake(-5))
			}

			context.globalAlpha = Math.min(1, flake.radius / 2.5)
			context.beginPath()
			context.arc(flake.x, flake.y, flake.radius, 0, Math.PI * 2)
			context.fill()
		}

		requestAnimationFrame(draw)
	}

	requestAnimationFrame(draw)
}

// Confetti

interface Piece {
	x: number
	y: number
	vx: number
	vy: number
	size: number
	rotation: number
	spin: number
	color: string
	shape: 'square' | 'circle' | 'star'
}

const confettiColors = ['#ef4444', '#fbbf24', '#22c55e', '#ffffff', '#38bdf8', '#f472b6']

function burstConfetti(canvas: HTMLCanvasElement, context: CanvasRenderingContext2D): void {
	const pieces: Piece[] = Array.from({ length: 160 }, (_, i) => {
		const fromLeft = i % 2 === 0
		const angle = (fromLeft ? -60 : -120) * (Math.PI / 180) + (Math.random() - 0.5) * 0.9
		const speed = Math.random() * 10 + 9

		return {
			x: fromLeft ? 0 : window.innerWidth,
			y: window.innerHeight * 0.75,
			vx: Math.cos(angle) * speed,
			vy: Math.sin(angle) * speed,
			size: Math.random() * 6 + 5,
			rotation: Math.random() * Math.PI,
			spin: (Math.random() - 0.5) * 0.4,
			color: confettiColors[Math.floor(Math.random() * confettiColors.length)],
			shape: (['square', 'circle', 'star'] as const)[Math.floor(Math.random() * 3)],
		}
	})

	const started = performance.now()

	const draw = (time: number) => {
		const elapsed = time - started
		context.clearRect(0, 0, window.innerWidth, window.innerHeight)
		context.globalAlpha = Math.max(0, 1 - elapsed / 3500)

		for (const piece of pieces) {
			piece.vy += 0.25
			piece.vx *= 0.99
			piece.x += piece.vx
			piece.y += piece.vy
			piece.rotation += piece.spin

			context.save()
			context.translate(piece.x, piece.y)
			context.rotate(piece.rotation)
			context.fillStyle = piece.color

			if (piece.shape === 'circle') {
				context.beginPath()
				context.arc(0, 0, piece.size / 2, 0, Math.PI * 2)
				context.fill()
			} else if (piece.shape === 'star') {
				context.font = `${piece.size * 2}px sans-serif`
				context.fillText('★', -piece.size / 2, piece.size / 2)
			} else {
				context.fillRect(-piece.size / 2, -piece.size / 4, piece.size, piece.size / 2)
			}

			context.restore()
		}

		if (elapsed < 3500) {
			requestAnimationFrame(draw)
		} else {
			context.clearRect(0, 0, canvas.width, canvas.height)
		}
	}

	requestAnimationFrame(draw)
}

// Letter tiles, which mirror what's typed in the invisible answer input

function updateTiles(input: HTMLInputElement): void {
	const tiles = input.closest('label')?.querySelector<HTMLElement>('[data-tiles]')

	if (!tiles) {
		return
	}

	const letters = [...input.value.replace(/[^\p{L}\p{N}]/gu, '')]
	const focused = document.activeElement === input

	tiles.querySelectorAll<HTMLElement>('[data-tile]').forEach((tile, index) => {
		tile.textContent = letters[index] ?? ''
		tile.classList.toggle('is-filled', index < letters.length)
		tile.classList.toggle('is-active', focused && index === letters.length)
	})

	tiles.classList.toggle('is-overflowing', letters.length > tiles.querySelectorAll('[data-tile]').length)
}

const isAnswerInput = (target: EventTarget | null): target is HTMLInputElement =>
	target instanceof HTMLInputElement && target.matches('[data-answer-input]')

for (const event of ['input', 'focusin', 'focusout']) {
	document.addEventListener(event, (e) => {
		if (isAnswerInput(e.target)) {
			// The input loses focus after focusout has fired
			requestAnimationFrame(() => updateTiles(e.target as HTMLInputElement))
		}
	})
}

// Sound clues

document.addEventListener('click', (e) => {
	const button = (e.target as HTMLElement).closest('[data-sound-play]')
	const player = button?.closest<HTMLElement>('[data-sound]')
	const audio = player?.querySelector('audio')

	if (!player || !audio) {
		return
	}

	// Always start from the beginning, so tapping again replays the sound
	audio.currentTime = 0
	audio.play()
	player.classList.add('is-playing')
	navigator.vibrate?.(30)

	audio.onended = () => player.classList.remove('is-playing')
	audio.onpause = () => player.classList.remove('is-playing')
})

// Image clues, tapping the image shows it full screen, tapping anywhere closes it again

document.addEventListener('click', (e) => {
	const target = e.target as HTMLElement
	const openButton = target.closest('[data-image-open]')

	if (openButton) {
		openButton.closest('[data-image]')?.querySelector<HTMLDialogElement>('[data-image-dialog]')?.showModal()

		return
	}

	target.closest<HTMLDialogElement>('[data-image-dialog]')?.close()
})

// Keep the current ornament in view when the tracker has more ornaments than fit on screen

function centerCurrentOrnament(smooth: boolean): void {
	const tracker = document.querySelector<HTMLElement>('[data-tracker]')
	const current = tracker?.querySelector<HTMLElement>('[data-current="true"]') ?? tracker?.lastElementChild as HTMLElement | null

	if (!tracker || !current) {
		return
	}

	// Scrolling the tracker itself, so the page doesn't move like it would with `scrollIntoView()`
	tracker.scrollTo({
		left: current.offsetLeft - tracker.offsetLeft - (tracker.clientWidth - current.offsetWidth) / 2,
		behavior: smooth ? 'smooth' : 'instant',
	})
}

centerCurrentOrnament(false)

// React to an answer being checked

const confettiCanvas = document.querySelector<HTMLCanvasElement>('#confetti')!
const confettiContext = fitCanvas(confettiCanvas)

document.body.addEventListener('htmx:afterSettle', () => {
	centerCurrentOrnament(true)

	const riddle = document.querySelector<HTMLElement>('#riddle')

	if (riddle?.dataset.state === 'wrong') {
		const card = riddle.querySelector<HTMLElement>('.candy-cane')
		card?.classList.add('animate-shake')
		navigator.vibrate?.([60, 40, 60])
		riddle.querySelector<HTMLInputElement>('[data-answer-input]')?.focus()
	}

	if (riddle?.dataset.state === 'solved') {
		navigator.vibrate?.(120)

		if (!reducedMotion) {
			burstConfetti(confettiCanvas, confettiContext)
		}
	}
})

if (!reducedMotion) {
	startSnow(document.querySelector<HTMLCanvasElement>('#snow')!)
}
