// A player without sound, for the music and voice note patterns. Play moves the position, and the range input sets it.
// Required hooks: .js-player (with data-duration in seconds) around .js-player-toggle, .js-player-seek (range input in
// seconds) and .js-player-time. Optional: .js-player-start, which goes back to the start.
// --played on .js-player is the position as a percentage. data-playing is set while it plays.
const TICK = 250;

const to_time = (seconds) => `${Math.floor(seconds / 60)}:${String(Math.floor(seconds % 60)).padStart(2, "0")}`;

function init_player(player) {
  const duration = Number(player.dataset.duration);
  const toggle = player.querySelector(".js-player-toggle");
  const seek = player.querySelector(".js-player-seek");
  const time = player.querySelector(".js-player-time");
  let position = Number(seek.value);
  let timer = 0;

  function render() {
    player.style.setProperty("--played", `${(position / duration) * 100}%`);
    seek.value = Math.floor(position);
    seek.setAttribute("aria-valuetext", `${to_time(position)} of ${to_time(duration)}`);
    time.textContent = to_time(position);
  }

  function set_playing(is_playing) {
    clearInterval(timer);
    player.toggleAttribute("data-playing", is_playing);
    toggle.setAttribute("aria-label", is_playing ? "Pause" : "Play");
    if (is_playing) timer = setInterval(advance, TICK);
  }

  function advance() {
    position = Math.min(duration, position + TICK / 1000);
    render();
    if (position === duration) set_playing(false);
  }

  toggle.addEventListener("click", () => {
    if (position === duration) position = 0;
    set_playing(!player.hasAttribute("data-playing"));
  });
  seek.addEventListener("input", () => {
    position = Number(seek.value);
    render();
  });
  player.querySelector(".js-player-start")?.addEventListener("click", () => {
    position = 0;
    set_playing(false);
    render();
  });

  render();
}

export function init_players() {
  document.querySelectorAll(".js-player").forEach(init_player);
}
