const YOUTUBE = /^https?:\/\/(?:www\.|m\.)?(?:youtube\.com\/(?:watch\?(?:.*&)?v=|embed\/|shorts\/)|youtu\.be\/)([\w-]{11})/;

// CKEditor menyimpan video sebagai <oembed url="...">. Di halaman publik diubah menjadi pemutar.
export default function initMediaEmbed() {
  document.querySelectorAll('figure.media oembed[url]').forEach((element) => {
    const url = element.getAttribute('url');
    const id = url.match(YOUTUBE)?.[1];

    if (id) {
      const frame = document.createElement('iframe');
      frame.src = `https://www.youtube-nocookie.com/embed/${id}`;
      frame.title = 'Video YouTube';
      frame.loading = 'lazy';
      frame.allow = 'encrypted-media; picture-in-picture; fullscreen';
      frame.referrerPolicy = 'strict-origin-when-cross-origin';
      frame.className = 'media-frame';
      element.replaceWith(frame);
    } else if (/^https?:\/\//.test(url)) {
      const link = document.createElement('a');
      link.href = url;
      link.textContent = url;
      link.rel = 'noopener noreferrer';
      element.replaceWith(link);
    }
  });
}
