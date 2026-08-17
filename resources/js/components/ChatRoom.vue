<template>
  <section class="chat-room">
    <header>
      <h1>Realtime Chat</h1>
      <p>Messages stream in over the broadcast channel.</p>
    </header>
    <ul>
      <li v-for="message in messages" :key="message.id">
        <strong>{{ message.user_name }}</strong>: {{ message.body }}
      </li>
    </ul>
  </section>
</template>

<script setup>
defineProps({
  messages: { type: Array, default: () => [] },
});
</script>
