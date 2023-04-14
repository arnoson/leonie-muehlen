panel.plugin('arnoson/extend', {
  components: {
    'k-item': {
      extends: 'k-item',
      props: ['filename'],
      async mounted() {
        const { filename } = this
        if (!filename) return

        const { data } = await fetch(`/api/pages/bilder/files/${filename}`, {
          method: 'GET',
          headers: { 'X-CSRF': panel.$system.csrf },
        }).then((response) => response.json())

        if (!data) return

        if (data.content.group) this.$el.dataset.optionGroup = 'true'
      },
    },
  },
})
