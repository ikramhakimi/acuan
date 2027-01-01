// Writes the chosen button color into the code of the embed pattern, so Copy takes it along.
// Required hooks: .js-embed around .js-embed-color (a color input) and a code block with data-color="…" in its code.
function init_embed(embed) {
  const input = embed.querySelector(".js-embed-color");
  const source = embed.querySelector(".js-code-block-source");

  const write_color = () => {
    source.textContent = source.textContent.replace(/data-color="[^"]*"/, `data-color="${input.value}"`);
  };

  input.addEventListener("input", write_color);
  // The browser can restore the last color when people come back to the page.
  write_color();
}

export function init_embeds() {
  document.querySelectorAll(".js-embed").forEach(init_embed);
}
