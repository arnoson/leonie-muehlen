panel.plugin('arnoson/extend', {
  components: {
    'k-item': {
      extends: 'k-item',

      props: ['type'],

      async mounted() {
        const { link, type } = this
        if (type !== 'image') return

        let result = await fetch(`/api/${link}`, {
          method: 'GET',
          headers: { 'X-CSRF': panel.$system.csrf },
        }).then((response) => response.json())

        if (!result.data) return

        // prettier-ignore
        const { content: { group }, parent } = result.data
        if (group) this.$el.dataset.optionGroup = 'true'

        if (!parent) return

        const status = await this.getFileStatus(parent.id)
        if (status === 'draft') this.$el.dataset.optionDraft = 'true'
      },

      methods: {
        async getFileStatus(parentId) {
          const encodedId = parentId.replace('/', '+')
          const { data } = await fetch(`/api/pages/${encodedId}`, {
            method: 'GET',
            headers: { 'X-CSRF': panel.$system.csrf },
          }).then((response) => response.json())
          return data.status
        },
      },
    },
  },
})
